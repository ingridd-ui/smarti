<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>bibliotheque/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('bibliotheque'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('approvisionnement'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div id="main_content_approvisionnement" class="vd_content-section clearfix"> <!-- Main content start -->
    <h1 class="page-title">
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('approvisionnement'); ?>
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
                <div id="tab_para" class="tab-pane active">
                    <form style="margin-top:10px;" id="approvisionnement_stockt_para" class="form-horizontal">
                        <div class="row">
                            <div class="col-xs-12 col-md-6">
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("date"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <div class="input-group input-border"> 
                                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                            <input value="<?php echo date('01/m/Y') ?>" id="approvisionnement_startdate" name="approvisionnement_startdate" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("du"); ?> dd/mm/yyyy">
                                            <input value="<?php echo date('t/m/Y') ?>" id="approvisionnement_enddate" name="approvisionnement_enddate" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("aux"); ?> dd/mm/yyyy">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("fournisseur"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select id="approvisionnement_fsr" name="approvisionnement_fsr" placeholder="<?php echo $this->lang->line("fournisseur"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsFsr->getSelectOption("nom"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("remarque"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <input class="width-100" type="text" id="approvisionnement_remarque" name="approvisionnement_remarque" placeholder="<?php echo $this->lang->line("remarque"); ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-12 col-md-6">
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("modeaffichage"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select id="approvisionnement_modeaffichage" name="approvisionnement_modeaffichage" placeholder="<?php echo $this->lang->line("modeaffichage"); ?>" class="validate[required] width-100">
                                            <option value="tabulaire"><?php echo $this->lang->line("tabulaire"); ?></option>
                                            <option value="pdf">PDF</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("option"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select id="approvisionnement_option" name="approvisionnement_option" placeholder="<?php echo $this->lang->line("touttrans"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <option value="1"><?php echo $this->lang->line("confirmer"); ?></option>
                                            <option value="0"><?php echo $this->lang->line("noconfirmer"); ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="panel-footer ar">
                <button onclick="approvisionnement_search(this)" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
            </div>  
        </div>
    </div>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('listeapprovisionnement'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>bibliotheque/approvisionnement')" > <i class="fa fa-refresh"></i> </div>
                <div class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>
                <div  class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div class="table-responsive">
            <div class="width-100 text-right koriss-btn-action">
                <button onclick="approvisionnement_new()" class="btn btn-primary"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('newappro'); ?></button>
            </div>
            <?php
            if ($displaymode == 'pdf') {
                ?>
                <div id="report_engine_displayer" class="width-100 ks-rpt-contenair">
                    <object style='width: 100%; height: 100%;' data='<?php echo $url ?>' type='application/pdf'> <p>Not found</p></object> 
                </div>
                <?php
            } else {
                ?>
                <table class="table table-hover" id="dt_approvisionnement_list">
                    <thead>
                        <tr>
                            <th class="ac">
                                #
                            </th>
                            <th>
                                <?php echo $this->lang->line('date'); ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('numapprovisionnement'); ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('fournisseur'); ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('remarque'); ?>
                            </th>
                            <th class="ar">
                                <?php echo $this->lang->line('montanttotal'); ?>
                            </th>
                            <th style="min-width: 80px;" class="ac">
                                <?php echo $this->lang->line('action'); ?>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($dataset) {
                            $i = 1;
                            foreach ($dataset as $row) {
                                ?>
                                <tr>
                                    <td class="ac"><?php echo $i++; ?></td>
                                    <td><?php echo $row->dateAppro; ?></td>
                                    <td><?php echo $row->numappro; ?></td>
                                    <td><?php echo $row->fournisseur; ?></td>
                                    <td><?php echo $row->remarque; ?></td>
                                    <td class="ar"><?php echo gl_format_number($row->montantNet); ?></td>
                                    <td class="ac">
                                        <?php
                                        if (!$row->isConfirmed) {
                                            ?>
                                            <button onclick="approvisionnement_edit(<?php echo $row->id; ?>)" title="<?php echo $this->lang->line('edit'); ?>" type="button" class="btn btn-warning btn-sm"><i class="fa fa-pencil"></i></button>
                                            <button id="btn_del_<?php echo $row->id; ?>"   data-id="<?php echo $row->id; ?>" onclick="approvisionnement_conf_delete(this)" title="<?php echo $this->lang->line('delete'); ?>" type="button" class="btn btn-danger btn-sm"><i class="fa fa-trash-o"></i></button>
                                            <button id="btn_conf_<?php echo $row->id; ?>" data-id="<?php echo $row->id; ?>" onclick="conf_approvisionnement_confirm(this)" title="<?php echo $this->lang->line('confirmer'); ?>" type="button" class="btn btn-success btn-sm"><i class="fa fa-thumbs-up"></i></button>
                                            <?php }
                                        ?>
                                        <button onclick="approvisionnement_getpdf(<?php echo $row->id; ?>)" title="<?php echo $this->lang->line('print'); ?>" type="button" class="btn btn-info btn-sm"><i class="fa fa-print"></i></button>

                                    </td>
                                </tr>
                                <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
                <?php
            }
            ?>
        </div>

    </div>

    <div class="panel-footer ar">

    </div>
</div> <!-- Main content end -->
<koriss class="hide" id="koriss_rpt_approvisionnement_header">
    <div style="margin-bottom: 10px; background: #424242;" class="panel-heading">
        <h3 style="color: #FFF;" class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('etatapprovisionnement'); ?> / PDF</h3>
        <div style="margin-top: 20px; margin-right: 10px;" class="vd_panel-menu">
            <div  class="menu entypo-icon forbiden" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>
</koriss>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        var oTable = $("#dt_approvisionnement_list, #dt_approvisionnement_import").dataTable({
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
        $("#main_content_approvisionnement select").select2({allowClear: true});
        clear_select2error();
    });

    function approvisionnement_search() {
        var para = "search=1&dd=" + $('#approvisionnement_startdate').val() + "&df=" + $('#approvisionnement_enddate').val() +
                "&fournisseur=" + $('#approvisionnement_fsr').val() +
                "&remarque=" + $('#approvisionnement_remarque').val() +
                "&option=" + $('#approvisionnement_option').val() +
                "&displaymode=" + $('#approvisionnement_modeaffichage').val();
        ajaxview("<?php echo base_url(); ?>bibliotheque/approvisionnement", null, para);
    }

    function approvisionnement_getpdf(id) {
        try {
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>bibliotheque/approvisionnement_print",
                data: {
                    id: id
                },
                success: function (data) {
                    result = isjson(data);
                    if (result) {
                        unwait();
                        result = isjson(data);
                        if (result) {
                            if ($.trim(result.status) == "success") {
                                popupform($('#koriss_rpt_approvisionnement_header').html() + '<div class="width-100 ks-rpt-contenair">' + result.view + '</div>', false, false, 'lg');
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

    function approvisionnement_edit(id) {
        var para = "id=" + id;
        ajaxview("<?php echo base_url(); ?>bibliotheque/approvisionnement_edit", null, para);
    }
    function approvisionnement_new() {
        ajaxview("<?php echo base_url(); ?>bibliotheque/approvisionnement_new");
    }

    function approvisionnement_conf_delete(me) {
        confirmbox("approvisionnement_delete('" + $(me).attr("id") + "')");
    }

    function conf_approvisionnement_confirm(me) {
        confirmbox("approvisionnement_confirm('#" + $(me).attr("id") + "')");
    }
    
    function approvisionnement_delete(btn) {
        var id = $("#" + btn).attr("data-id");
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>bibliotheque/approvisionnement_delete",
                data: {
                    id: id,
                    idProforma: $("#" + btn).attr("data-proforma")
                },
                success: function (data) {
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('msg_success'); ?>", null, "success");
                        ajaxview("<?php echo base_url(); ?>bibliotheque/approvisionnement");
                    } else {
                        notify("<?php echo $this->lang->line('msg_server_error'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            unwait();
        }

    }

    function approvisionnement_confirm(btn_id) {
        try {
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>bibliotheque/approvisionnement_confirm",
                data: {
                    id: $(btn_id).attr("data-id"),
                },
                success: function (data) {
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                notify("<?php echo $this->lang->line('msg_success'); ?>", null, "success");
                                ajaxview("<?php echo base_url(); ?>bibliotheque/approvisionnement");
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

</script>