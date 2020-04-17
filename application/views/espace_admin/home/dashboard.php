<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:"><span class="fa fa-home"></span> <?php echo $this->lang->line('DASHBOARD'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('DASHBOARD'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply refacturee the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Refacturee Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Refacturee Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Refacturee Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div id="main_content_facture" class="vd_content-section clearfix"> <!-- Main content start -->
    <h1 class="page-title">
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('DASHBOARD'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"><i class="fa fa-wrench"></i> Paramètre de recherche</h3>
            <div class="vd_panel-menu">
                <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
            </div>
        </div>
        <div class="panel-body" style="display: block; padding: 10px 0 0;">
            <div class="tab-content mgbt-xs-20">
                <div id="tab_para" class="tab-pane active">
                    <form class="form-horizontal">
                        <div class="row">
                            <div class="col-xs-12 col-md-6">
                                <div class="form-group">
                                    <label class="col-sm-4 control-label">Année scolaire</label>
                                    <div class="col-sm-8 controls">
                                        <select id="para_anneescholaire" placeholder="Année scolaire" class="validate[required] width-100">
                                            <?php $rsAnnee->getSelectOption("description", $annee); ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="panel-footer ar">
                <button onclick="dashboard_recherche(this)" type="button" class="btn btn-info"><i class="fa fa-search"></i> Rechercher</button>
            </div>  
        </div>
    </div>
    <div class="row">
        <div class="col-md-5">
            <div class="panel widget">
                <div class="panel-heading vd_bg-green">
                    <h3 class="panel-title"> <span class="menu-icon"> <i class="icon-graph"></i> </span> Effectif des étudiants </h3>
                    <div class="vd_panel-menu">
                        <div  class="menu entypo-icon"  onclick="functionnalite_desactiver(this)" > <i class="fa fa-refresh"></i> </div>
                        <div onclick="reload_tableau(this)"  class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
                        <div  onclick="functionnalite_desactiver(this)" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
                    </div>
                </div>
                <div style="background: #e7e7e7;" class="panel-body-list pd-15">
                    <div id="effectif_etudiant" class="chart" style="height: 350px;"> </div>
                </div>
            </div>
        </div>
        <div class="col-md-7">
            <div class="panel widget">
                <div class="panel-heading vd_bg-green">
                    <h3 class="panel-title"> <span class="menu-icon"> <i class="icon-graph"></i> </span> Effectif des étudiants par niveau</h3>
                    <div class="vd_panel-menu">
                        <div  class="menu entypo-icon"  onclick="functionnalite_desactiver(this)" > <i class="fa fa-refresh"></i> </div>
                        <div onclick="reload_tableau(this)"  class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
                        <div  onclick="functionnalite_desactiver(this)" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
                    </div>
                </div>
                <div style="background: #e7e7e7;" class="panel-body-list pd-15">
                    <div id="effectif_par_filiere" class="chart" style="height: 350px;"> </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="panel widget">
                <div class="panel-heading vd_bg-green">
                    <h3 class="panel-title"> <span class="menu-icon"> <i class="icon-graph"></i> </span> Depense vs Revenu</h3>
                    <div class="vd_panel-menu">
                        <div  class="menu entypo-icon"  onclick="functionnalite_desactiver(this)" > <i class="fa fa-refresh"></i> </div>
                        <div onclick="reload_tableau(this)"  class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
                        <div  onclick="functionnalite_desactiver(this)" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
                    </div>
                </div>
                <div style="background: #e7e7e7;" class="panel-body-list pd-15">
                    <div id="depense_revenu" class="chart" style="height: 350px;"> </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="panel widget">
                <div class="panel-heading vd_bg-green">
                    <h3 class="panel-title"> <span class="menu-icon"> <i class="icon-graph"></i> </span> Depense mensuelle par rapport à l'année scolaire précédent </h3>
                    <div class="vd_panel-menu">
                        <div  class="menu entypo-icon"  onclick="functionnalite_desactiver(this)" > <i class="fa fa-refresh"></i> </div>
                        <div onclick="reload_tableau(this)"  class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
                        <div  onclick="functionnalite_desactiver(this)" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
                    </div>
                </div>
                <div style="background: #e7e7e7;" class="panel-body-list pd-15">
                    <div id="dep_men_an_1_an" class="chart" style="height: 350px;"> </div>
                </div>
            </div>
        </div>
    </div>  
</div>

<script type="text/javascript">

    function dashboard_recherche() {
        var para = "search=1&annee=" + $('#para_anneescholaire').val() +"&type_bilan=" + $('#type_bilan').val();
        ajaxview("<?php echo base_url(); ?>administration/dashboard", null, para);
    }

    function init_effectif_etudiant() {
        var chart = AmCharts.makeChart("effectif_etudiant", {
            "type": "pie",
            "theme": "light",

            "fontFamily": 'Open Sans',

            "color": '#888',

            "dataProvider": [{
                    "sexe": "F.",
                    "value": <?php echo $effectif['f']; ?>
                }, {
                    "sexe": "G.",
                    "value": <?php echo $effectif['m']; ?>
                }],
            "valueField": "value",
            "titleField": "sexe",
            "outlineAlpha": 0.4,
            "depth3D": 45,
            "balloonText": "[[title]]<br><span style='font-size:14px'><b>[[value]]</b> ([[percents]]%)</span>",
            "angle": 10,
            "exportConfig": {
                menuItems: [{
                        icon: '/lib/3/images/export.png',
                        format: 'png'
                    }]
            }
        });

        jQuery('.chart_7_chart_input').off().on('input change', function () {
            var property = jQuery(this).data('property');
            var target = chart;
            var value = Number(this.value);
            chart.startDuration = 0;

            if (property == 'innerRadius') {
                value += "%";
            }

            target[property] = value;
            chart.validateNow();
        });

        $('#init_effectif_etudiant').closest('.portlet').find('.fullscreen').click(function () {
            chart.invalidateSize();
        });
    }

    function init_effectif_par_filiere() {
        var chart = AmCharts.makeChart("effectif_par_filiere", {
            "type": "serial",
            "theme": "light",
            "pathToImages": "<?php echo base_url(); ?>assets/plugins/amcharts/amcharts/images/",
            "autoMargins": true,
            "fontFamily": 'Open Sans',
            "color": '#888',

            "dataProvider": [<?php echo $effectif_par_filiere ?>],
            "valueAxes": [{
                    "axisAlpha": 0,
                    "position": "left"
                }],
            "startDuration": 1,
            "graphs": [{
                    "alphaField": "alpha",
                    "balloonText": "<span style='font-size:13px;'>[[title]] [[category]]:<b>[[value]]</b> [[additional]]</span>",
                    "dashLengthField": "dashLengthColumn",
                    "fillAlphas": 1,
                    "title": "Garçon",
                    "type": "column",
                    "valueField": "m"
                }, {
                    "balloonText": "<span style='font-size:13px;'>[[title]] [[category]]:<b>[[value]]</b> [[additional]]</span>",
                    "bullet": "round",
                    "dashLengthField": "dashLengthLine",
                    "lineThickness": 3,
                    "bulletSize": 7,
                    "bulletBorderAlpha": 1,
                    "bulletColor": "#FFFFFF",
                    "useLineColorForBulletBorder": true,
                    "bulletBorderThickness": 10,
                    "fillAlphas": 0,
                    "lineAlpha": 1,
                    "title": "Fille",
                    "valueField": "f"
                }],
            "categoryField": "niveau",
            "categoryAxis": {
                "gridPosition": "start",
                "axisAlpha": 0,
                "tickLength": 0,
                "labelRotation": 45
            }
        });

        $('#effectif_par_filiere').closest('.portlet').find('.fullscreen').click(function () {
            chart.invalidateSize();
        });
    }

    function init_depense_revenu() {
        var chart = AmCharts.makeChart("depense_revenu", {
            "type": "serial",
            "theme": "light",
            "pathToImages": "<?php echo base_url(); ?>assets/plugins/amcharts/amcharts/images/",
            "autoMargins": true,
            "fontFamily": 'Open Sans',
            "color": '#888',

            "dataProvider": [<?php echo $depense_revenu ?>],
            "valueAxes": [{
                    "axisAlpha": 0,
                    "position": "left"
                }],
            "startDuration": 1,
            "graphs": [{
                    "alphaField": "alpha",
                    "balloonText": "<span style='font-size:13px;'>[[title]] [[category]]:<b>[[value]]</b> [[additional]]</span>",
                    "dashLengthField": "dashLengthColumn",
                    "fillAlphas": 1,
                    "title": "Revenu",
                    "type": "column",
                    "valueField": "enc"
                }, {
                    "balloonText": "<span style='font-size:13px;'>[[title]] [[category]]:<b>[[value]]</b> [[additional]]</span>",
                    "bullet": "round",
                    "dashLengthField": "dashLengthLine",
                    "lineThickness": 3,
                    "bulletSize": 7,
                    "bulletBorderAlpha": 1,
                    "bulletColor": "#FFFFFF",
                    "useLineColorForBulletBorder": true,
                    "bulletBorderThickness": 10,
                    "fillAlphas": 0,
                    "lineAlpha": 1,
                    "title": "Dépense",
                    "valueField": "dep"
                }],
            "categoryField": "Mois",
            "categoryAxis": {
                "gridPosition": "start",
                "axisAlpha": 0,
                "tickLength": 0,
                "labelRotation": 45
            }
        });

        $('#depense_revenu').closest('.portlet').find('.fullscreen').click(function () {
            chart.invalidateSize();
        });
    }

    function init_dep_men_an_1_an() {

        var myChart = echarts.init(document.getElementById('dep_men_an_1_an'));
        myChart.setOption({
            lang: 'EN',
            tooltip: {
                trigger: 'axis'
            },
            legend: {
                data: ['<?php echo $currentYear_1 ?>', '<?php echo $currentYear ?>']
            },
            toolbox: {
                show: true,
                feature: {
                    mark: {
                        show: true
                    },
                    dataView: {
                        show: true,
                        readOnly: false
                    },
                    magicType: {
                        show: true,
                        type: ['line', 'bar']
                    },
                    restore: {
                        show: true
                    },
                    saveAsImage: {
                        show: true
                    }
                }
            },
            calculable: true,
            xAxis: [{
                    type: 'category',
                    data: ['Jan', 'Fev', 'Mar', 'Avr', 'Mai', 'Jui', 'Juil', 'Auo', 'Sep', 'Oct', 'Nov', 'Dec']
                }],
            yAxis: [{
                    type: 'value',
                    splitArea: {
                        show: true
                    }
                }],
            series: [{
                    name: '<?php echo $currentYear_1 ?>',
                    type: 'bar',
                    data: [<?php echo implode(',', array_values($depense_1)) ?>]
                }, {
                    name: '<?php echo $currentYear ?>',
                    type: 'bar',
                    data: [<?php echo implode(',', array_values($depense)) ?>]
                }]
        });
    }
    
</script>

<script type="text/javascript">

    $(document).ready(function () {
        $("#para_anneescholaire, #type_bilan").select2({allowClear: true});
        setTimeout(function () {
            init_effectif_etudiant();
            init_effectif_par_filiere();
            init_depense_revenu();
            init_dep_men_an_1_an();
        }, 1000);
    });
</script>
<style>
    .amcharts-chart-div a{ display: none !important;}
</style>