<div class="container">
    <div class="row mt-4">
        <div class="col-12">
            
            <div class="mb-3" id="widget-data">
                
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function(){
        const chartLabels = <?= json_encode($data['widget_data']['labels']) ?>.map(String);
        const uniqueVisits = <?= json_encode($data['widget_data']['unique_visitors']) ?>;
        const returningVisits = <?= json_encode($data['widget_data']['returning_visitors']) ?>;
        const chartType = "<?= $data['chart_type'] ?>";
        

        console.log(chartLabels);

        const options = {
            chart: {
                type: chartType,
                height: 350,
                zoom: {enabled: false},
                toolbar: {show: true}
            },
            labels: chartLabels,
            series: [
                { name: 'Unique Visitors', data: uniqueVisits},
                { name: 'Returning Visitors', data: returningVisits}
            ],
            xaxis: {
                type: 'category',
                categories: chartLabels,
                title: {text: 'Years'}
            },
            colors: ['#008FFB', '#00E396'],
            stroke: {
                curve: 'smooth',
                width: 3
            },
            markers: {
                size: 5
            },
            tooltip: {
                shared: true,
                intersect: false
            }
        };

        const chart = new ApexCharts(document.getElementById('widget-data'), options);
        chart.render();

    });
</script>