<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col-sm-6">
                    <h3 class="mb-0">About OJStat Widgets</h3>
                    <p class="small text-muted"><em>This page provides explanations of OJStat widgets.</em></p>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>/user">User</a></li>
                        <li class="breadcrumb-item active" aria-current="page">About Widget</li>
                    </ol>
                </div>
            </div>
            <div class="row">
                <div class="col-12 text-dark-alt">
                    <h5 class="fw-bold">What is a widget?</h5>
                    <p>A widget is a small card containing particular information that is placed on a particular part of the website. In OJStat, the information could be the number of total, unique, and returning visitors, or the number of visitors currently seeing the website.</p>
                    <p>An example of OJStat widget is shown below, showing the number of visitors grouped by years. The blue line indicates the unique visitor, while the green line indicates the returning visitor.</p>
                    <figure class="text-center">
                        <img src="<?= get_media('/pictures/about_widget.svg') ?>" class="img-thumbnail" width="300" alt="">
                        <figcaption class="small text-muted">An example of a widget.</figcaption>
                    </figure>
                    <h5 class="fw-bold">What generates a widget?</h5>
                    <p>In this version of OJStat, we use Apexcharts Library and Google Charts Library to generate widgets. These JavaScript libraries will be automatically added to your OJS website when you provide "placeholder" for the widgets. If your journal does not require an OJStat widget, those libraries will not be loaded.</p>
                    <h5 class="fw-bold">How many widgets can I add?</h5>
                    <p>Basically, you can add as many widgets as you want. However, you do not put the same widget twice. Also, it is recommended to put only the most needed widgets on your website, because too many widgets can slow down your website.</p>
                    <h5 class="fw-bold">What widgets are available?</h5>
                    <p>This version of OJStat has fewer widgets compared to the previous one. In the previous version, we used iframes to display widgets, which we thought ineffective. In this version, we provide the following widgets:</p>
                    <ol>
                        <li>Visitors Widget: This widget shows the number of visitors. You can pick yearly, monthly, or the current month data to display. So, there are three widgets for visitors. This widget uses ApexCharts Library.</li>
                        <li>Countries Widget: This widget shows the number of visitors grouped by countries in a form of a map. This widget uses Google Charts Library.</li>
                        <li>Online Visitors Widget: This widget shows the number of online visitors. This widget does not use any library.</li>
                        <li>Indexing Widget: This widget shows the number of your journal index, taken from Google Scholar and Index Copernicus. However, this widget works only when you provide your IDs associated with the two indexing services. This widget does not use any library.</li>
                    </ol>
                    <h5 class="fw-bold">How to add a widget?</h5>
                    <p>First, you need to add the two script tags in the header of your OJS website. This can be done easily in the journal manager/editor account (particularly under the <i>Distribution</i> menu). Then, you can generate code for the widget placeholder, which is basically an HTML element (a "div"). You can put the widget element in the OJS sidebar, which can be done in the <i>Custom Block Manager</i> section, under the website setting menu.</p>
                    <h5 class="fw-bold">What if I do not use a widget?</h5>
                    <p>Widget is just an optional element. Your OJStat report can be accessed through a link, which you can put somewhere in your OJS website.</p>
                </div>
            </div>
        </div>
    </div>
</main>
<script>
    $(document).ready(function(){
        $('#widgetLinks').addClass('menu-open');
        $('#aboutWidgetPgUrl').addClass('active');

    })
</script>