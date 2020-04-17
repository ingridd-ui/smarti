<style>
    .tab-pane{
        padding-top: 15px !important;
        min-height: 100px !important;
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
            <li><a href="javascript:" ><span class="fa fa-home"></span> <?php echo $this->lang->line('generalite'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('report'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('activtescholaire'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('activtscholaire'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"><i class="fa fa-wrench"></i> <?php echo $this->lang->line('searchparameter'); ?></h3>
            <div class="vd_panel-menu">
                <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
            </div>
        </div>
        <div style="display: block; padding: 10px 0 0;" class="panel-body">
            <div class="tab-content mgbt-xs-20">
                <div id="tab_data" class="tab-pane active">
                    <form class="form-horizontal">
                        <div class="row">
                            <div class="col-xs-12 col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("anneescholaire"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select id="para_anneescholaire" placeholder="<?php echo $this->lang->line("anneescholaire"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsYear->getSelectOption("year") ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="panel-footer ar">
                <button onclick="export_to_pdf(this)" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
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
                                    <li> <a href="javascript:" onclick="appro_refresh_fournisseur(this)"> <div class="menu-icon"><i class=" fa fa-file-excel-o"></i></div> <div class="menu-text forbiden"><?php echo $this->lang->line('export_to_excel'); ?></div> </a> </li>
                                    <li class="line"></li>
                                    <li> <a href="javascript:" onclick="conf_goto_approlist(this);"> <div class="menu-icon"><i class="fa fa-refresh"></i></div> <div class="menu-text forbiden"><?php echo $this->lang->line('refresh'); ?></div> </a> </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div  data-redirect-link="<?php echo base_url(); ?>generalite/home" data-window-type="flatdiv" data-title="<?php echo $this->lang->line('anneescholaire'); ?>" class="menu entypo-ico forbidenn"> <i class="fa fa-minus"></i> </div>       
                <div  data-redirect-link="<?php echo base_url(); ?>generalite/home" onclick="" class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <!-- Table -->
        <div style="padding-top:10px;" class="table-responsive" id="row_list_activites">
            <table id="list_activites" data-current-target="" class="table table-hover" >
                <thead>
                    <tr>
                        <th class="ac" style="max-width:30px;">#</th>
                        <th><?php echo $this->lang->line('description'); ?></th>
                        <th class="ac"><?php echo $this->lang->line('datedebut'); ?></th>
                        <th class="ac"><?php echo $this->lang->line('datefin'); ?></th>
                        <th class="ar"><?php echo $this->lang->line('montant'); ?></th>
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
            var oTable = $("#list_activites").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                                            echo $this->session->userdata('language');
                                            ;
                                            ?>.js"},
                "iDisplayLength": 10,
                "aLengthMenu": [5, 10, 15, 25, 50, 100],
                "sPaginationType": "full_numbers"
            });
            $("#para_anneescholaire").select2({allowClear: true});
            clear_menu_errors();
        }
    });


    skipreadyfunction = true;



    function activite__cherche(me) {
        try {
            $("#report_engine_displayer").empty().addClass("hide");
            $("#row_list_activites").removeClass("hide");

            if ($("#para_anneescholaire").val() == "") {
                notify("<?php echo $this->lang->line('please_select_year'); ?>", null, "warning");
                return 0;
            }
            var oTable = $("#list_activites").dataTable();
            oTable.fnClearTable();
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>generalite/rpt_get_etat_activites",
                type: "post",
                data: {
                    year: $("#para_anneescholaire").val()
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        if ($.trim(result.status) == "success") {

                            var n = result.records.length, i = 0;
                            for (i = 0; i < n; i++) {
                                var a = oTable.fnAddData([
                                    '<td><div class="ac width-100"> ' + (i + 1) + '</div></td>',
                                    '<td>' + result.records[i].titre + '</td>',
                                    '<td><div class="ac width-100">' + result.records[i].dateDebut + '</td>',
                                    '<td><div class="ac width-100">' + result.records[i].dateFin + '</div></td>',
                                    '<td><div class="ar width-100">' + result.records[i].montant + '</div></td>'
                                ]);
                            }
                            $("#list_activites .display_none").parent().remove();
                            $("#list_activites .colspan").parent().attr("colspan", 4);
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            notify("<?php echo $this->lang->line('jsfailend'); ?> : " + err, null, "error");
            $(me).button("reset");
        }
    }



    function export_to_pdf() {
        try {
            $("#report_engine_displayer").empty().removeClass("hide");
            $("#row_list_activites").addClass("hide");

            if ($("#listeleve").val() == "") {
                notify("<?php echo $this->lang->line('please_select_eleve'); ?>", null, "warning");
                return 0;
            }
            var oTable = $("#list_activites").dataTable();
            oTable.fnClearTable();
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>generalite/rpt_get_etat_activites/pdf",
                type: "post",
                data: {
                    year: $("#para_anneescholaire").val(),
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

