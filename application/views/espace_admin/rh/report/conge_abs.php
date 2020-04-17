<style>
    .tab-pane{
        padding-top: 15px !important;
    }

    .form-actions{
        background: #E5E5E5;
        margin: -10px;
    }

    #option_panel .form-wizard .nav > li > a {
        padding: 7px;
    }



</style>
<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>resourcehumaine/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('HR'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('report'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('conge_abs'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div class="vd_content-section clearfix"> <!-- Main content start -->
    <h1 class="page-title">
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('conge_abs'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"><i class="fa fa-wrench"></i> <?php echo $this->lang->line('searchparameter'); ?></h3>
            <div class="vd_panel-menu">
                <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
            </div>
        </div>
        <div class="panel-body" style="display: block; padding: 10px 0 0;">
            <div class="tab-content mgbt-xs-20">
                <div id="tab_data" class="tab-pane active">

                    <form class="form-horizontal">
                        <div class="row">
                            <div class="col-xs-12 col-sm-6 col-md-6">
                                <div id="para_row_liste_staff" class="form-group">
                                    <label class="col-sm-5 control-label"><?php echo $this->lang->line("stafflist"); ?></label>
                                    <div class="col-sm-7 controls">
                                        <select id="para_list_staff" placeholder="<?php echo $this->lang->line("stafflist"); ?>" class=" width-100">
                                            <option></option>
                                            <?php $rsEmployee->getSelectOption("nompren", NULL, "tel"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div  class="form-group">
                                    <label class="col-sm-5 control-label"><?php echo $this->lang->line("periode"); ?></label>
                                    <div class="col-sm-7 controls">
                                        <div class="input-group input-border"> 
                                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                            <input id="startdate" name="startdate" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("du"); ?> dd/mm/yyyy">
                                            <input id="enddate" name="enddate" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("aux"); ?> dd/mm/yyyy">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="panel-footer ar">
                <button onclick="liste_cherche(this)" id="btn_search" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
            </div>  
        </div>
    </div>

    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('searchresult'); ?></h3>
            <div class="vd_panel-menu">
                <div class=" menu entypo-icon smaller-font">
                    <div data-action="click-trigger"  class="menu-trigger"> <i class="fa fa-gear"></i> </div>
                    <div class="vd_mega-menu-content  width-xs-2  left-xs" data-action="click-target" style="display: none;">
                        <div class="child-menu">
                            <div class="content-list content-menu">
                                <ul class="list-wrapper pd-lr-10">
                                    <li> <a onclick="export_to_pdf(this)" href="javascript:"> <div class="menu-icon"><i class=" fa fa-file-pdf-o"></i></div> <div class="menu-text"><?php echo $this->lang->line('export_to_pdf'); ?></div> </a> </li>
                                    <li> <a href="javascript:"> <div class="menu-icon"><i class=" fa fa-file-excel-o"></i></div> <div class="menu-text forbiden"><?php echo $this->lang->line('export_to_excel'); ?></div> </a> </li>
                                    <li class="line"></li>
                                    <li> <a href="javascript:"> <div class="menu-icon"><i class="fa fa-refresh"></i></div> <div class="menu-text forbiden"><?php echo $this->lang->line('refresh'); ?></div> </a> </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div data-redirect-link="<?php echo base_url(); ?>resourcehumaine/home" data-window-type="flatdiv" data-title="<?php echo $this->lang->line('staff'); ?>" class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>       
                <div  data-redirect-link="<?php echo base_url(); ?>resourcehumaine/home" class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <!-- Table -->
        <div style="padding-top:10px;" id="row_dt_staff_conges">
            <table id="dt_staff_conges" data-current-target="" class="table table-hover" >
                <thead>
                    <tr>
                        <th class="ac" style="max-width:30px;">#</th>
                        <th><?php echo $this->lang->line('nompren'); ?></th>
                        <th><?php echo $this->lang->line('tel'); ?></th>
                        <th class="ac"><?php echo $this->lang->line('payee'); ?></th>
                        <th class="ac"><?php echo $this->lang->line('periode'); ?></th>
                        <th class="ac"><?php echo $this->lang->line('dureej'); ?></th>
                    </tr>
                </thead>
            </table>
        </div>

        <div style="padding-top:10px;" id="row_dt_prof_abs" class="hide">
            <table id="dt_prof_abs" data-current-target="" class="table table-hover" >
                <thead>
                    <tr>
                        <th class="ac" style="max-width:30px;">#</th>
                        <th><?php echo $this->lang->line('nompren'); ?></th>
                        <th><?php echo $this->lang->line('tel'); ?></th>
                        <th class="ac"><?php echo $this->lang->line('date'); ?></th>
                        <th class="ac"><?php echo $this->lang->line('dureeh'); ?></th>
                    </tr>
                </thead>
            </table>
        </div>

        <div id="report_engine_displayer" class="width-100 hide ks-rpt-contenair">

        </div>
    </div>

    <div class="panel-footer ar">



    </div>
</div> <!-- Main content end -->


<script type="text/javascript">
    $(document).ready(function () {

        if (!skipreadyfunction) {
            var oTable = $("#dt_staff_conges, #dt_prof_abs").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                                            echo $this->session->userdata('language');
                                            ;
                                            ?>.js"},
                "iDisplayLength": 5,
                "aLengthMenu": [5, 10, 15, 25, 50, 100]
            });
            $("#para_advanceoption, #para_list_prof, #para_list_staff").select2({allowClear: true});

            $(".datepicker").datepicker({
                language: '<?php echo $this->session->userdata('language'); ?>',
                format: 'dd/mm/yyyy',
                autoclose: true
            });
            clear_menu_errors();
        }
    });


    skipreadyfunction = true;

    function liste_cherche() {
        try {
           
            var oTable = $("#dt_staff_conges").dataTable();
            oTable.fnClearTable();
            $("#row_dt_staff_conges").removeClass("hide");
            $("#report_engine_displayer").addClass("hide");
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>resourcehumaine/rpt_get_conge_abs",
                type: "post",
                data: {
                    staff: $("#para_list_staff").val(),
                    datedebut: $("#startdate").val(),
                    datefin: $("#enddate").val()
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            var n = result.records.length, i = 0;
                            var oTable = $("#dt_staff_conges").dataTable();
                            for (i = 0; i < n; i++) {
                                p = (result.records[i].isPaid == 0) ? '<?php echo $this->lang->line('no'); ?>' : '<?php echo $this->lang->line('yes'); ?>';
                                var a = oTable.fnAddData([
                                    '<td><div class="ac width-100"> ' + (i + 1) + '</div></td>',
                                    '<td>' + result.records[i].nompren + '</td>',
                                    '<td>' + result.records[i].tel + '</td>',
                                    '<td><div class="ac width-100">' + p + '</div></td>',
                                    '<td><div class="ac width-100">' + result.records[i].periode + '</div></td>',
                                    '<td><div class="ac width-100">' + result.records[i].duree + '</div></td>'
                                ]);
                            }
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            notify("<?php echo $this->lang->line('jsfailend'); ?> : " + err, null, "error");
            unwait();
        }
    }

    function export_to_pdf() {
        try {
            $("#report_engine_displayer").empty().removeClass("hide");
            $("#row_dt_staff_conges").addClass("hide");
            $("#row_dt_prof_abs").addClass("hide");

            var oTable = $("#list_staff").dataTable();
            oTable.fnClearTable();
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>resourcehumaine/rpt_get_conge_abs/pdf",
                type: "post",
                data: {
                    option: $("#para_advanceoption").val(),
                    prof: $("#para_list_prof").val(),
                    staff: $("#para_list_staff").val(),
                    datedebut: $("#startdate").val(),
                    datefin: $("#enddate").val(),
                    titre: $("#reporttitle").val(),
                    rpt_date: $("#reportdate").val()
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            $("#report_engine_displayer").empty().append(result.rpt);
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            unwait();
            notify("<?php echo $this->lang->line('jsfailend'); ?> : " + err, null, "error");
        }
    }

</script>

