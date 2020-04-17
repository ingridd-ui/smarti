<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>resourcehumaine/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('HR'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('report'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('pret'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div id="main_content_pretfsr" class="vd_content-section clearfix"> <!-- Main content start -->
    <h1 class="page-title">
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('salary'); ?>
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
                    <form id="pret_stockt_para" class="form-horizontal">
                        <div class="row">
                            <div class="col-xs-12 col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("datepret"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <div class="input-group input-border"> 
                                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                            <input id="pret_startdate" name="pret_startdate" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("du"); ?> dd/mm/yyyy">
                                            <input id="pret_enddate" name="pret_enddate" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("aux"); ?> dd/mm/yyyy">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("remarque"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <input class="width-100" type="text" id="pret_remarque" name="pret_remarque" placeholder="<?php echo $this->lang->line("remarque"); ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line('transaction'); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select id="etatpret_transaction" placeholder="<?php echo $this->lang->line('confirmer'); ?>" class="width-100">
                                            <option value="1"><?php echo $this->lang->line('confirm'); ?></option>
                                            <option value="0"><?php echo $this->lang->line('noconfirmer'); ?></option>
                                            <option value=""><?php echo $this->lang->line('touttrans'); ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("employe"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select id="pret_employe" name="pret_employe" placeholder="<?php echo $this->lang->line("employe"); ?>" class="validate[required] width-100">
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
                    <button onclick="etatpret_search()" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                    <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
                        <span class="caret"></span>
                    </button>
                    <ul class="dropdown-menu" role="menu">
                        <li><a onclick="etatpret_searchpdf()" href="javascript:"><i class="fa fa-file-pdf-o"></i> PDF</a></li>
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
                </span><?php echo $this->lang->line('listepret'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>resourcehumaine/etatpret')" > <i class="fa fa-refresh"></i> </div>
                <div class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>
                <div  class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div style="padding-top: 10px;" class="table-responsive">
            <table class="table table-hover" id="dt_pret_list">
                <thead>
                    <tr>
                        <th class="ac">
                            #
                        </th>
                        <th>
                            <?php echo $this->lang->line('datepret'); ?>
                        </th>
                        <th>
                            <?php echo $this->lang->line('employe'); ?>
                        </th>
                        <th>
                            <?php echo $this->lang->line('remarque'); ?>
                        </th>
                        <th class="ar">
                            <?php echo $this->lang->line('montantpret'); ?>
                        </th>
                        <th class="ar">
                            <?php echo $this->lang->line('mensualite'); ?>
                        </th>
                        <th class="ar">
                            <?php echo $this->lang->line('resteapayer'); ?>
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
                                <td style="vertical-align:middle;"><?php echo $this->lang->line('totalpret'); ?></td>
                                <td>
                                    <input type="text" class="form-control width-100 ar" placeholder="0.00" disabled="" id="etatpret_totalpret">
                                </td>
                            </tr>
                            <tr id="montanttotal_row">
                                <td style="vertical-align:middle;"><?php echo $this->lang->line('totalapayer'); ?></td>
                                <td>
                                    <input type="text" class="form-control width-100 ar" placeholder="0.00" disabled="" id="etatpret_montant_restant">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div> <!-- Main content end -->
<koriss class="hide" id="koriss_rpt_pret_header">
    <div style="margin-bottom: 10px; background: #424242;" class="panel-heading">
        <h3 style="color: #FFF;" class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('pret'); ?> / PDF</h3>
        <div style="margin-top: 20px; margin-right: 10px;" class="vd_panel-menu">
            <div  class="menu entypo-icon forbiden" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>
</koriss>

<script type="text/javascript">
    jQuery(document).ready(function ($) {
        var oTable = $("#dt_pret_list, #dt_pret_import").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                            echo $this->session->userdata('language');
                            ;
                            ?>.js"},
            "iDisplayLength": 10,
            "aLengthMenu": [5, 10, 20, 50, 100]
        });
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
        $("#pret_employe, #etatpret_transaction").select2({allowClear: true});
        clear_select2error();
    });

    function etatpret_search() {
        try {
            wait();
            var oTable = $("#dt_pret_list").dataTable();
            oTable.fnClearTable();
            $('#etatpret_totalpret, #etatpret_montant_restant').val('');
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resourcehumaine/etatpret_search",
                data: {
                    remarque: $("#pret_remarque").val(),
                    start_date: $("#pret_startdate").val(),
                    end_date: $("#pret_enddate").val(),
                    employe: $("#pret_employe").val(),
                    transaction: $("#etatpret_transaction").val(),
                },
                success: function (data) {
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                var n = result.records.length, i = 0,
                                        montantPret = 0, restePayer = 0;
                                for (i = 0; i < n; i++) {
                                    montantPret += result.records[i].montantPret * 1;
                                    restePayer += result.records[i].restePayer * 1;
                                    var a = oTable.fnAddData([
                                        '<td><div class="ac width-100"> ' + (i + 1) + '</div></td>',
                                        '<td>' + result.records[i].datePret + '</td>',
                                        '<td>' + result.records[i].employe + '</td>',
                                        '<td>' + result.records[i].remarque + '</td>',
                                        '<td><div class="width-100 ar">' + accounting.formatNumber(number_pre_acct_format(result.records[i].montantPret, '<?php echo $this->session->userdata('language') ?>'), 2) + '</div></td>',
                                        '<td><div class="width-100 ar">' + accounting.formatNumber(number_pre_acct_format(result.records[i].mensualite, '<?php echo $this->session->userdata('language') ?>'), 2) + '</div></td>',
                                        '<td><div class="width-100 ar">' + accounting.formatNumber(number_pre_acct_format(result.records[i].restePayer, '<?php echo $this->session->userdata('language') ?>'), 2) + '</div></td>',
                                        '<td>\
                                            <div class="width-100 ac">\
                                                <div class="btn-group">\
                                                    <button type="button" class="btn btn-primary btn-xs dropdown-toggle" data-toggle="dropdown">\
                                                       <span class="caret"></span>\
                                                    </button>\
                                                    <ul data-idpret="' + result.records[i].id + '" class="dropdown-menu" role="menu">\
                                                        <li><a onclick="etatpret_getpretpdf(this)" href="javascript:"><i class="fa fa-file-pdf-o"></i> PDF</a></li>\
                                                        <li class="disabled"><a href="javascript:"><i class="fa fa-file-excel-o"></i> Excel</a></li>\
                                                    </ul>\
                                                </div>\
                                            </div>\
                                        </td>'
                                    ]);
                                }
                                $('#etatpret_totalpret').val(accounting.formatNumber(number_pre_acct_format(montantPret + '', '<?php echo $this->session->userdata('language') ?>'), 2));
                                $('#etatpret_montant_restant').val(accounting.formatNumber(number_pre_acct_format(restePayer + '', '<?php echo $this->session->userdata('language') ?>'), 2));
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

    function etatpret_searchpdf() {
        try {
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resourcehumaine/etatpret_search",
                data: {
                    remarque: $("#pret_remarque").val(),
                    start_date: $("#pret_startdate").val(),
                    end_date: $("#pret_enddate").val(),
                    employe: $("#pret_employe").val(),
                    transaction: $("#etatpret_transaction").val(),
                    isPDF: 'yes'
                },
                success: function (data) {
                    var result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                popupform($('#koriss_rpt_pret_header').html() + '<div class="width-100 ks-rpt-contenair">' + result.view + '</div>', false, false, 'lg');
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

    function etatpret_getpretpdf(me) {
        try {
            wait();
            $('#etatvente_montant_total').val('');
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resourcehumaine/etatpret_getpdf",
                data: {
                    idpret: $(me).parents('ul').attr('data-idpret')
                },
                success: function (data) {
                    result = isjson(data);
                    if (result) {
                        unwait();
                        result = isjson(data);
                        if (result) {
                            if ($.trim(result.status) == "success") {
                                popupform($('#koriss_rpt_pret_header').html() + '<div class="width-100 ks-rpt-contenair">' + result.view + '</div>', false, false, 'lg');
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