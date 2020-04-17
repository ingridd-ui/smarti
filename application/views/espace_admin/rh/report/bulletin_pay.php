<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>resourcehumaine/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('HR'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('report'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('bulletinpaie'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div id="main_content_bulletinfsr" class="vd_content-section clearfix"> <!-- Main content start -->
    <h1 class="page-title">
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('bulletinpaie'); ?>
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
                    <form id="bulletin_stockt_para" class="form-horizontal">
                        <div class="row">
                            <div class="col-xs-12 col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("option"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select id="para_option" placeholder="<?php echo $this->lang->line("option"); ?>" class="validate[required] width-100">
                                            <option value="e"><?php echo $this->lang->line("employe"); ?></option>
                                            <option value="p"><?php echo $this->lang->line("enseignant"); ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("year"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <div class="input-group input-border"> 
                                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                            <input id="para_year" name="startdate" class="datepicker no-bd" type="text" placeholder="AAAA">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("month"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <div class="input-group input-border"> 
                                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                            <input id="para_month" name="startdate" class="datepicker no-bd" type="text" placeholder="MM">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="panel-footer ar">
                <div class="btn-group">
                    <button onclick="etatbulletin_search()" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                    <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
                        <span class="caret"></span>
                    </button>
                    <ul class="dropdown-menu" role="menu">
                        <li><a onclick="etatbulletin_searchpdf()" href="javascript:"><i class="fa fa-file-pdf-o"></i> PDF</a></li>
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
                </span><?php echo $this->lang->line('salarylist'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>resourcehumaine/rpt_bulletin_salaire')" > <i class="fa fa-refresh"></i> </div>
                <div class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>
                <div  class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div style="padding-top: 10px;" class="table-responsive">
            <table class="table table-hover" id="dt_bulletin_list">
                <thead>
                    <tr>
                        <th class="ac">
                            #
                        </th>
                        <th>
                            <?php echo $this->lang->line('employe'); ?>
                        </th>
                        <th>
                            <?php echo $this->lang->line('remarque'); ?>
                        </th>
                        <th class="ar">
                            <?php echo $this->lang->line('salairenet'); ?>
                        </th>
                        <th style="min-width: 80px;" class="ac">
                            <?php echo $this->lang->line('action'); ?>
                        </th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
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
                                    <input type="text" class="form-control width-100 ar" placeholder="0.00" disabled="" id="etat_montanttotal">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div> <!-- Main content end -->
<koriss class="hide" id="koriss_rpt_bulletin_header">
    <div style="margin-bottom: 10px; background: #424242;" class="panel-heading">
        <h3 style="color: #FFF;" class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('bulletin'); ?> / PDF</h3>
        <div style="margin-top: 20px; margin-right: 10px;" class="vd_panel-menu">
            <div  class="menu entypo-icon forbiden" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>
</koriss>

<script type="text/javascript">
    jQuery(document).ready(function ($) {
        var oTable = $("#dt_bulletin_list, #dt_bulletin_import").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                            echo $this->session->userdata('language');
                            ;
                            ?>.js"},
            "iDisplayLength": 10,
            "aLengthMenu": [5, 10, 20, 50, 100]
        });
        $("#para_month").datepicker({
                language: '<?php echo $this->session->userdata('language'); ?>',
                format: 'mm',
                startView: 'months',
                minViewMode: 'months',
                autoclose: true
            });
            $("#para_year").datepicker({
                language: '<?php echo $this->session->userdata('language'); ?>',
                format: 'yyyy',
                startView: 'years',
                minViewMode: 'years',
                autoclose: true
            });
        $("#para_option").select2({allowClear: true});
    });

    function etatbulletin_search() {
        try {
            wait();
            var oTable = $("#dt_bulletin_list").dataTable();
            oTable.fnClearTable();
            $('#etat_montanttotal').val('');
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resourcehumaine/etatbulletin_search",
                data: {
                    option: $("#para_option").val(),
                    annee: $("#para_year").val(),
                    mois: $("#para_month").val()
                },
                success: function (data) {
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                var n = result.records.length, i = 0,
                                        total = 0;
                                for (i = 0; i < n; i++) {
                                    total += result.records[i].montantNet * 1;
                                    var a = oTable.fnAddData([
                                        '<td><div class="ac width-100"> ' + (i + 1) + '</div></td>',
                                        '<td>' + result.records[i].employe + '</td>',
                                        '<td>' + result.records[i].remark + '</td>',
                                        '<td><div class="width-100 ar">' + accounting.formatNumber(number_pre_acct_format(result.records[i].montantNet + '', '<?php echo $this->session->userdata('language') ?>'), 2)+ '</div></td>',
                                        '<td>\
                                            <div class="width-100 ac">\
                                                <div class="btn-group">\
                                                    <button type="button" class="btn btn-primary btn-xs dropdown-toggle" data-toggle="dropdown">\
                                                       <span class="caret"></span>\
                                                    </button>\
                                                    <ul data-idbulletin="' + result.records[i].id + '" class="dropdown-menu" role="menu">\
                                                        <li><a onclick="etatbulletin_getbulletinpdf(this)" href="javascript:"><i class="fa fa-file-pdf-o"></i> PDF</a></li>\
                                                        <li class="disabled"><a href="javascript:"><i class="fa fa-file-excel-o"></i> Excel</a></li>\
                                                    </ul>\
                                                </div>\
                                            </div>\
                                        </td>'
                                    ]);
                                }
                                $('#etat_montanttotal').val(accounting.formatNumber(number_pre_acct_format(total + '', '<?php echo $this->session->userdata('language') ?>'), 2));
                                break;
                            default :
                                notify("<?php echo $this->lang->line('msg_fail'); ?>", null, "error");
                                break;
                        }
                    } else {
                        notify("<?php echo $this->lang->line('msg_server_error'); ?>", null, "error");
                    }
                    unwait();
                }
            });
        } catch (err) {
            unwait();
        }
    }

    function etatbulletin_searchpdf() {
        try {
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resourcehumaine/etatbulletin_search/pdf",
                data: {
                    option: $("#para_option").val(),
                    annee: $("#para_year").val(),
                    mois: $("#para_month").val(),
                    isPDF: 'yes'
                },
                success: function (data) {
                    var result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                popupform($('#koriss_rpt_bulletin_header').html() + '<div class="width-100 ks-rpt-contenair">' + result.view + '</div>', false, false, 'lg');
                                break;
                            default :
                                notify("<?php echo $this->lang->line('msg_fail'); ?>", null, "error");
                                break;
                        }
                    } else {
                        notify("<?php echo $this->lang->line('msg_server_error'); ?>", null, "error");
                    }
                    unwait();
                }
            });
        } catch (err) {
            unwait();
        }
    }

    function etatbulletin_getbulletinpdf(me) {
        try {
            wait();
            $('#etatvente_montant_total').val('');
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resourcehumaine/rpt_get_bulletin_salaire",
                data: {
                    option: $("#para_option").val(),
                    annee: $("#para_year").val(),
                    mois: $("#para_month").val(),
                    idSalaire: $(me).parents('ul').attr('data-idbulletin'),
                    employe: $(me).parents('tr').find('td:eq(1)').text()
                },
                success: function (data) {
                    result = isjson(data);
                    if (result) {
                        unwait();
                        result = isjson(data);
                        if (result) {
                            if ($.trim(result.status) == "success") {
                                popupform($('#koriss_rpt_bulletin_header').html() + '<div class="width-100 ks-rpt-contenair">' + result.view + '</div>', false, false, 'lg');
                            }
                        } else {
                            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                        }
                    } else {
                        notify("<?php echo $this->lang->line('msg_server_error'); ?>", null, "error");
                    }
                    unwait();
                }
            });
        } catch (err) {
            unwait();
        }
    }




</script>