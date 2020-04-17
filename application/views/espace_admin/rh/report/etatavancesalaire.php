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
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('avancesalaire'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('avancesalaire'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"><i class="fa fa-wrench"></i> <?php echo $this->lang->line('searchparam'); ?></h3>
            <div class="vd_panel-menu">
                <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
            </div>
        </div>
        <div class="panel-body" style="display: block; padding: 10px 0 0;">
            <div class="tab-content mgbt-xs-20">
                <div style="padding-top: 10px;" id="tab_para" class="tab-pane active">
                    <form id="avcsal_stockt_para" class="form-horizontal">
                        <div class="row">
                            <div class="col-xs-12 col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("date"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <div class="input-group input-border"> 
                                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                            <input id="avcsal_startdate" name="avcsal_startdate" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("du"); ?> dd/mm/yyyy">
                                            <input id="avcsal_enddate" name="avcsal_enddate" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("aux"); ?> dd/mm/yyyy">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("remarque"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <input class="width-100" type="text" id="avcsal_remarque" name="avcsal_remarque" placeholder="<?php echo $this->lang->line("remarque"); ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line('transaction'); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select id="etatavcsal_transaction" placeholder="<?php echo $this->lang->line('confirmer'); ?>" class="width-100">
                                            <option value="1"><?php echo $this->lang->line('confirm'); ?></option>
                                            <option value="0"><?php echo $this->lang->line('noconfirmer'); ?></option>
                                            <option value=""><?php echo $this->lang->line('touttrans'); ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("employe"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select id="avcsal_employe" name="avcsal_employe" placeholder="<?php echo $this->lang->line("employe"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsEmployee->getSelectOption("nompren"); ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="panel-footer ar">
                <div class="btn-group">
                    <button onclick="etatavcsal_search()" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                    <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
                        <span class="caret"></span>
                    </button>
                    <ul class="dropdown-menu" role="menu">
                        <li><a onclick="etatavcsal_searchpdf()" href="javascript:"><i class="fa fa-file-pdf-o"></i> PDF</a></li>
                        <li class="disabled"><a class="forbiden" href="javascript:"><i class="fa fa-file-excel-o"></i> Excel</a></li>
                        <li class="divider"></li>
                        <li class="disabled"><a class="forbiden" href="javascript:"><?php echo $this->lang->line('autre'); ?></a></li>
                    </ul>
                </div>
            </div>  
        </div>
    </div>

    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('resultatrecherche'); ?></h3>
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
        <div style="padding-top:10px;" class="table-responsive" id="row_list_staff">
            <table id="list_staff" data-current-target="" class="table table-hover" >
                <thead>
                    <tr>
                        <th class="ac" style="max-width:30px;">#</th>
                        <th><?php echo $this->lang->line('nompren'); ?></th>
                        <th><?php echo $this->lang->line('tel'); ?></th>
                        <th><?php echo $this->lang->line('dateoctroie'); ?></th>
                        <th><?php echo $this->lang->line('remarque'); ?></th>
                        <th class="ar"><?php echo $this->lang->line('montant'); ?></th>
                    </tr>
                </thead>

            </table>
        </div>
        <div id="report_engine_displayer" class="width-100 hide ks-rpt-contenair">

        </div>
    </div>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-body" style="margin:0; padding: 10px 0 0 0;">
            <div style="margin:0; padding: 0;" class="row">
                <div class="col-md-5 col-md-offset-7 no-padding">
                    <table id="vente_table_amt" style="margin:0;" class="table-condensed table">
                        <tbody>
                            <tr id="montanttotal_row">
                                <td style="vertical-align:middle;"><?php echo $this->lang->line('montanttotal'); ?></td>
                                <td>
                                    <input type="text" class="form-control width-100 ar" placeholder="0.00" disabled="" id="avcsal_montanttotal">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="panel-footer ar"></div>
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
                "sPaginationType": "full_numbers"
            });
            $(".datepicker").datepicker({
                language: '<?php echo $this->session->userdata('language'); ?>',
                format: 'dd/mm/yyyy',
                autoclose: true
            });
            $("#avcsal_employe, #etatavcsal_transaction").select2({allowClear: true});
            clear_select2error();
        }
    });


    skipreadyfunction = true;

    function etatavcsal_search(me) {
        try {
            $("#report_engine_displayer").empty().addClass("hide");
            $("#row_list_staff").removeClass("hide");
            wait();
            var oTable = $("#list_staff").dataTable();
            $('#avcsal_montanttotal').val('');
            oTable.fnClearTable();
            $.ajax({
                url: "<?php echo base_url(); ?>resourcehumaine/etatavancesalaire_export",
                type: "post",
                data: {
                    remarque: $("#avcsal_remarque").val(),
                    start_date: $("#avcsal_startdate").val(),
                    end_date: $("#avcsal_enddate").val(),
                    employe: $("#avcsal_employe").val(),
                    transaction: $("#etatavcsal_transaction").val(),
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            var n = result.records.length, i = 0, total = 0;
                            for (i = 0; i < n; i++) {
                                total += result.records[i].montant * 1;
                                var a = oTable.fnAddData([
                                    '<td><div class="ac width-100"> ' + (i + 1) + '</div></td>',
                                    '<td>' + result.records[i].nompren + '</td>',
                                    '<td>' + result.records[i].tel + '</td>',
                                    '<td>' + result.records[i].dateOctroie + '</td>',
                                    '<td>' + result.records[i].remarque + '</td>',
                                    '<td><div class="ar width-100">' + accounting.formatNumber(number_pre_acct_format(result.records[i].montant, '<?php echo $this->session->userdata('language') ?>'), 2) + '</div></td>'
                                ]);
                            }
                            $('#avcsal_montanttotal').val(accounting.formatNumber(number_pre_acct_format(total + '', '<?php echo $this->session->userdata('language') ?>'), 2));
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



    function etatavcsal_searchpdf() {
        try {
            $("#report_engine_displayer").empty().removeClass("hide");
            $("#row_list_staff").addClass("hide");

            var oTable = $("#list_staff").dataTable();
            oTable.fnClearTable();
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>resourcehumaine/etatavancesalaire_export/pdf",
                type: "post",
                data: {
                    remarque: $("#avcsal_remarque").val(),
                    start_date: $("#avcsal_startdate").val(),
                    end_date: $("#avcsal_enddate").val(),
                    employe: $("#avcsal_employe").val(),
                    transaction: $("#etatavcsal_transaction").val(),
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

