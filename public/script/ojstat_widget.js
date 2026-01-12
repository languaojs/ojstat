/**
 * OJStat – Open Journal Statistics
 * ----------------------------------------
 * Client-side widget script for displaying OJStat widgets
 * in Open Journal Systems (OJS).
 *
 * Author: Zainurrahman
 * Project: OJStat
 */

(function () {
    const ojstat_script = document.currentScript;
    if (!ojstat_script || !ojstat_script.src) return;
    const ojstat_url = new URL(ojstat_script.src);
    const ojstat_siteid = ojstat_url.searchParams.get('ojstatsiteid');

    const ojstat_segments = ojstat_url.pathname.split('/').filter(Boolean);
    const ojstat_basePath = ojstat_segments.length ? `/${ojstat_segments[0]}` : '';
    const ojstat_baseUrl = `${ojstat_url.origin}${ojstat_basePath}`;
    const ojstat_api_url = `${ojstat_baseUrl}/ojstatapi`;


    document.addEventListener('DOMContentLoaded', () => {


        const ojstatWidgets = document.querySelectorAll('.ojstat-widget-div');
        ojstatWidgets.forEach(widget => {
            const config = {
                el: widget,
                apex: widget.dataset.owApex === 'true',
                gchart: widget.dataset.owGchart === 'true',
                category: widget.dataset.owCategory || null,
                range: widget.dataset.owRange || null,
                style: widget.dataset.owStyle || null,
                siteid: ojstat_siteid
            };
            ojstatInitWidget(config);
        });
    });


    const ojstatWidgetDependencyLoader = {
        apex: null,
        gchart: null
    }

    function ojstatLoadScriptOnce(key, src, globalCheck) {
        if (ojstatWidgetDependencyLoader[key]) return ojstatWidgetDependencyLoader[key];
        ojstatWidgetDependencyLoader[key] = new Promise((resolve, reject) => {
            if (globalCheck()) {
                resolve();
                return;
            }

            const script = document.createElement('script');
            script.src = src;
            script.onload = resolve;
            script.onerror = reject;
            document.head.appendChild(script);
        });
        return ojstatWidgetDependencyLoader[key];
    }

    async function ojstatEnsureDependencies(config) {
        const promises = [];
        if (config.apex) {
            promises.push(
                ojstatLoadScriptOnce(
                    'apex',
                    'https://cdn.jsdelivr.net/npm/apexcharts',
                    () => window.ApexCharts
                )
            );
        }
        if (config.gchart) {
            promises.push(
                ojstatLoadScriptOnce(
                    'gchart',
                    'https://www.gstatic.com/charts/loader.js',
                    () => window.google && google.charts
                ).then(() => {
                    google.charts.load('current', { packages: ['geochart'] });
                    return new Promise(resolve => google.charts.setOnLoadCallback(resolve));
                })
            );
        }
        await Promise.all(promises);
    }

    async function ojstatInitWidget(config) {
        try {
            await ojstatEnsureDependencies(config);
            const data = await ojstatFetchWidgetData(config);
            ojstatRenderWidget(config, data);
        } catch (err) {
            ojstatRenderError(config.el, err);
        }
    }

    function ojstatRenderWidget(config, data) {
        switch (config.category) {
            case 'visitor':
                ojstatRenderVisitorWidget(config, data)
                break;
            case 'country':
                ojstatRenderCountryWidget(config, data);
                break;
            case 'onlinevisitor':
                ojstatRenderOnlineVisitorWidget(config, data);
                break;
            case 'gscholar':
                ojstatRenderGscholarWidget(config, data);
                break;
            case 'gscholar-apex':
                ojstatRenderGscholarApexWidget(config, data);
                break;
            case 'index-copernicus':
                ojstatRenderIciWidget(config, data)
                break;
            default:
                config.el.innerHTML = 'Unknown Widget';
        }
    }

    async function ojstatFetchWidgetData(config) {
        const api_gateway_path = ojstat_api_url + '/api_gateway';

        try {
            const response = await fetch(api_gateway_path, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    siteid: config.siteid,
                    category: config.category,
                    style: config.style,
                    range: config.range,
                    apex: config.apex,
                    gchart: config.gchart
                })
            });
            if (!response.ok) {
                throw new Error(`API error ${response.status}`);
            }
            const data = await response.json();
            return data;
        } catch (err) {
            throw err;
        }
    }

    function ojstatRenderVisitorWidget(config, data) {
        config.el.innerHTML = '';
        const options = {
            chart: {
                type: config.style,
                height: 350,
                zoom: { enabled: false },
                toolbar: { show: true }
            },
            series: [
                { name: 'Unique Visitors', data: data.unique_visitors },
                { name: 'Returning Visitors', data: data.returning_visitors }
            ],
            xaxis: {
                type: 'category',
                categories: data.labels,
                title: {
                    text: data.timeframe
                }
            },
            title: {
                text: data.title,
                align: 'left'
            },
            colors: ['#008FFB', '#00E396'],
            stroke: { curve: 'smooth', width: 3 },
            markers: { size: 5 },
            tooltip: { shared: true, intersect: false }
        }

        const chart = new ApexCharts(config.el, options);
        chart.render();
    }

    function ojstatRenderCountryWidget(config, data) {
        config.el.innerHTML = '';
        data = google.visualization.arrayToDataTable(data.mapData);
        const options = {
            backgroundColor: 'transparent',
            datalessRegionColor: 'rgba(255,255,255,0.1)',
            defaultColor: '#f5f5f5',
            colorAxis: {
                colors: ['#667c91', '#42586e']
            },
            tooltip: {
                textStyle: {
                    color: '#212529'
                },
                showColorCode: true,
                isHtml: true
            },
            enableRegionInteractivity: true,
            keepAspectRatio: true,
            legend: {
                textStyle: {
                    color: '#0f6ceeff',
                    fontSize: 12,
                    bold: true
                },
                numberFormat: '#,###',
                position: 'bottom'
            }
        }
        const chart = new google.visualization.GeoChart(config.el);
        chart.draw(data, options);
        window.addEventListener('resize', () => {
            chart.draw(data, options);
        });

    }

    function ojstatRenderOnlineVisitorWidget(config, data) {
        const span = config.el.querySelector('#owOnlineVisitor');
        span.textContent = data.online_visitors;
    }

    function ojstatRenderGscholarWidget(config, data) {
        config.el.querySelector('#gs-label-all').textContent = data.labels.all
        config.el.querySelector('#gs-label-since').textContent = data.labels.since
        config.el.querySelector('#gs-citations-all').textContent = data.citations.all;
        config.el.querySelector('#gs-citations-since').textContent = data.citations.since;
        config.el.querySelector('#gs-h-all').textContent = data.h_index.all;
        config.el.querySelector('#gs-h-since').textContent = data.h_index.since;
        config.el.querySelector('#gs-i10-all').textContent = data.i10_index.all;
        config.el.querySelector('#gs-i10-since').textContent = data.i10_index.since;
    }

    function ojstatRenderGscholarApexWidget(config, data){
        config.el.innerHTML = '';
        const options = {
            chart: {
                type: config.style,
                height: 350,
                zoom: { enabled: false },
                toolbar: { show: true }
            },
            series: [
                { name: 'H5-index', data: data.h5index },
                { name: 'H5-median', data: data.h5median }
            ],
            xaxis: {
                type: 'category',
                categories: data.h5year,
                title: {
                    text: 'Year'
                }
            },
            title: {
                text: 'Google Scholar H5-index and H5-median',
                align: 'left'
            },
            colors: ['#008FFB', '#00E396'],
            stroke: { curve: 'smooth', width: 3 },
            markers: { size: 5 },
            tooltip: { shared: true, intersect: false }
        }

        const chart = new ApexCharts(config.el, options);
        chart.render();
    }

    function ojstatRenderIciWidget(config, data) {
        config.el.querySelector('#ici-latest-value').textContent = data.latest.value;
        config.el.querySelector('#ici-latest-year').textContent = '(' + data.latest.year + ')';
    }

    function ojstatRenderError(el, err) {
        console.error(err);
        el.innerHTML = `<small style="color:#b91c1c;">Widget failed to load</small>`;
    }

})();