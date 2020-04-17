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
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('employe'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('employe'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"><i class="fa fa-wrench"></i> <?php echo $this->lang->line('searchparameter'); ?></h3>
       </div>
        <div class="panel-body" style="display: block; padding: 10px 0 0;">
            <div class="tab-content mgbt-xs-20">
                <div id="tab_data" class="tab-pane active">
                    <form class="form-horizontal">
                        <div class="row">
                            <div class="col-xs-12 col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label class="col-sm-5 control-label"><?php echo $this->lang->line("option"); ?></label>
                                    <div class="col-sm-7 controls">
                                        <select id="para_advanceoption" placeholder="<?php echo $this->lang->line("advanceoption"); ?>" class=" width-100">
                                            <option value="personnel"><?php echo $this->lang->line("employe"); ?></option>
                                            <option value="enseignant"><?php echo $this->lang->line("enseignant"); ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6">

                            </div>
                        </div>
                    </form>
                </div>
                <div id="tab_column" class="tab-pane">
                    <div class="row">
                        <div class="col-xs-12 col-sm-6 col-md-7">

                        </div>
                    </div>
                </div>
                <div id="tab_other" class="tab-pane">
                    <div class="row">
                        <div class="col-xs-12 col-sm-6 col-md-7">
                            <div class="form-group">
                                <label class="col-sm-4 control-label"><?php echo $this->lang->line("reportheader"); ?></label>
                                <div class="col-sm-7 controls">
                                    <select id="para_reportheader" placeholder="<?php echo $this->lang->line("reportheader"); ?>" class="validate[required] width-100">
                                        <option></option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="panel-footer ar">
                <button onclick="export_to_pdf(this)" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
            </div>  
        </div>
    </div>

    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"><i class="fa fa-wrench"></i> <?php echo $this->lang->line('searchresult'); ?></h3>
            <div class="vd_panel-menu">
                <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
            </div>
        </div>
        <!-- Table -->
        <div class="hide" id="row_list_staff">
            <table id="list_staff" data-current-target="" class="table table-hover" >
                <thead>
                    <tr>
                        <th class="ac" style="max-width:30px;">#</th>
                        <th><?php echo $this->lang->line('nompren'); ?></th>
                        <th><?php echo $this->lang->line('tel'); ?></th>
                        <th><?php echo $this->lang->line('email'); ?></th>
                    </tr>
                </thead>
            </table>
        </div>

        <div id="report_engine_displayer" class="width-100 ks-rpt-contenair">

        </div>
    </div>
</div> <!-- Main content end -->


<script type="text/javascript">
    $(document).ready(function () {

        if (!skipreadyfunction) {
            var oTable = $("#list_staff").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
echo $this->session->userdata('language');
;
?>.js"},
                "iDisplayLength": 5,
                "aLengthMenu": [5, 10, 15, 25, 50, 100],
                "sPaginationType": "full_numbers", "aoColumns":
                        [
                            null,
                            null,
                            null,
                            null
                        ]
            });
            $("#para_advanceoption").select2();
            clear_menu_errors();
        }
    });


    skipreadyfunction = true;

    function liste_cherche(me) {
        try {
            $("#report_engine_displayer").empty().addClass("hide");
            $("#row_list_staff").removeClass("hide");

            wait();
            var oTable = $("#list_staff").dataTable();
            oTable.fnClearTable();
            $.ajax({
                url: "<?php echo base_url(); ?>resourcehumaine/rpt_get_list_staff",
                type: "post",
                data: {
                    option: $("#para_advanceoption").val(),
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        if ($.trim(result.status) == "success") {

                            var n = result.records.length, i = 0;
                            for (i = 0; i < n; i++) {
                                var a = oTable.fnAddData([
                                    '<td><div class="ac width-100"> ' + (i + 1) + '</div></td>',
                                    '<td>' + result.records[i].nompren + '</td>',
                                    '<td>' + result.records[i].email + '</td>',
                                    '<td>' + result.records[i].tel + '</td>'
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
            $("#row_list_staff").addClass("hide");

            var oTable = $("#list_staff").dataTable();
            oTable.fnClearTable();
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>resourcehumaine/rpt_get_list_staff/pdf",
                type: "post",
                data: {
                    option: $("#para_advanceoption").val(),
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

