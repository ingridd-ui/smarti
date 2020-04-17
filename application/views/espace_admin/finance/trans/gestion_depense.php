<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>finance/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('finance'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('paymenteffectuer'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('gestiondepense'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div id="main_content_" class="vd_content-section clearfix"> <!-- Main content start -->
    <h1 class="page-title">
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('gestiondepense'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"><i class="fa fa-wrench"></i> <?php echo $this->lang->line('searchparameter'); ?> </h3>
            <div class="vd_panel-menu">
                <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
            </div>
        </div>
        <div class="panel-body" style="display: block; padding: 10px 0 0;">
            <div class="tab-content mgbt-xs-20">
                <div style="margin-top: 10px;" id="tab_para" class="tab-pane active">
                    <form id="courier_sortant_search_form" class="form-horizontal">
                        <div class="row">
                            <div class="col-xs-12 col-md-6">
                                <div class="form-group">
                                    <label class="col-md-5 control-label"><?php echo $this->lang->line('datedepense'); ?></label>
                                    <div class="col-md-7 controls">
                                        <div class="input-group input-border"> 
                                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                            <input id="dep_startdate" value="<?php echo date('01/m/Y') ?>" name="dd" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("du"); ?> dd/mm/yyyy">
                                            <input id="dep_enddate" value="<?php echo date('t/m/Y') ?>" name="df" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("aux"); ?> dd/mm/yyyy">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-5 control-label"><?php echo $this->lang->line('montantmin'); ?></label>
                                    <div class="col-md-7 controls">
                                        <input class="width-100" type="text" id="dep_min" name="min" placeholder="... 0.00.">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-5 control-label"><?php echo $this->lang->line('montantmax'); ?></label>
                                    <div class="col-md-7 controls">
                                        <input class="width-100" type="text" id="dep_max" name="max" placeholder="... 0.00">
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-12 col-md-6">
                                <div class="form-group">
                                    <label class="col-md-5 control-label"> <?php echo $this->lang->line('modeaffichage'); ?></label>
                                    <div class="col-md-7 controls">
                                        <select id="depense_viewmode" name="viewmode" placeholder="<?php echo $this->lang->line('viewmode'); ?>" class="validate[required] width-100">
                                            <option value="tabulaire"><?php echo $this->lang->line('tabulaire'); ?></option>
                                            <option value="pdf">PDF</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-5 control-label"> <?php echo $this->lang->line('typedepense'); ?></label>
                                    <div class="col-md-7 controls">
                                        <select id="dep_typedepense" name="typedepense" placeholder="<?php echo $this->lang->line('typedepense'); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $typedepense->getSelectOption("libelle"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-5 control-label"><?php echo $this->lang->line('remarque'); ?></label>
                                    <div class="col-md-7 controls">
                                        <input class="width-100" type="text" id="dep_remarque" name="remarque" placeholder="<?php echo $this->lang->line('remarque'); ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="panel-footer ar">
                <button onclick="gestion_depense_search(this)" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
            </div>  
        </div>
    </div>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('liste_depense'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>finance/gestion_depense')" > <i class="fa fa-refresh"></i> </div>
                <div class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>
                <div  class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div class="table-responsive">
            <div class="width-100 text-right koriss-btn-action">
                <button onclick="gestion_depense_new()" class="btn btn-primary"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('newdepense'); ?></button>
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
                <table class="table table-hover" id="dt_liste_depense">
                    <thead>
                        <tr>
                            <th class="ac">#</th>
                            <th>
                                <?php echo $this->lang->line('numpaie'); ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('datedepense'); ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('libelle'); ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('beneficiaire'); ?>
                            </th>
                            <th class="ar">
                                <?php echo $this->lang->line('montant'); ?>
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
                                    <td class="ac"><?php echo $i++ ?></td>
                                    <td><?php echo $row->numpaie; ?></td>
                                    <td><?php echo $row->dateDepense; ?></td>
                                    <td><?php echo $row->libelle; ?></td>
                                    <td><?php echo $row->beneficiaire; ?></td>
                                    <td class="ar"><?php echo gl_format_number($row->montant); ?></td>
                                    <td class="ac">
                                        <?php
                                        if (!$row->isConfirmed) {
                                            ?>
                                            <button onclick="gestion_depense_confirm(<?php echo $row->id; ?>)" title="<?php echo $this->lang->line('confirm') ?>" class="btn btn-xs btn-success"><i class="fa fa-thumbs-up"></i></button>
                                            <button onclick="gestion_depense_edit(<?php echo $row->id; ?>)" title="<?php echo $this->lang->line('edit') ?>" class="btn btn-xs btn-primary"><i class="fa fa-pencil"></i></button>
                                            <button onclick="conf_gestion_depense_delete(<?php echo $row->id; ?>)" title="<?php echo $this->lang->line('delete') ?>" class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i></button>
                                            <?php
                                        }
                                        ?>
                                        <button onclick="generate_bon_caisse(<?php echo $row->id; ?>)" title="<?php echo $this->lang->line('boncaisse') ?>" class="btn btn-xs btn-info"><i class="fa fa-money"></i></button>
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
</div> <!-- Main content end -->
<koriss class="hide" id="koriss_rpt_depense_header">
    <div style="margin-bottom: 10px; background: #424242;" class="panel-heading">
        <h3 style="color: #FFF;" class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('etatfacture'); ?> / PDF</h3>
        <div style="margin-top: 20px; margin-right: 10px;" class="vd_panel-menu">
            <div  class="menu entypo-icon forbiden" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>
</koriss>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        var oTable = $("#dt_liste_depense").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
            "iDisplayLength": 20,
            "aLengthMenu": [20, 50, 100]
        });
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
        $("#dep_typedepense, #depense_viewmode").select2({allowClear: true});
        clear_select2error();
    });

    function generate_bon_caisse(id) {
        try {
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>finance/gestion_depense_bon_caisse",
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
                                popupform($('#koriss_rpt_depense_header').html() + '<div class="width-100 ks-rpt-contenair">' + result.view + '</div>', false, false, 'lg');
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

    function gestion_depense_search() {
        var para = "search=1&dd=" + $('#dep_startdate').val() + "&df=" + $('#dep_enddate').val() +
                "&typedepense=" + $('#dep_typedepense').val() +
                "&remarque=" + $('#dep_remarque').val() +
                "&min=" + $('#dep_min').val() +
                "&max=" + $('#dep_max').val() +
                "&viewmode=" + $('#depense_viewmode').val();
        ajaxview("<?php echo base_url(); ?>finance/gestion_depense", null, para);
    }

    function gestion_depense_confirm(id) {
        confirmbox('ajax_gestion_depense_confirm(' + id + ')');
    }

    function ajax_gestion_depense_confirm(id) {
        $.ajax({
            type: "POST",
            async: false,
            data: {
                id: id
            },
            url: "<?php echo base_url() . 'finance/gestion_depense_confirm'; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    ajaxview('<?php echo base_url(); ?>finance/gestion_depense');
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }
            }
        });
    }

    function conf_gestion_depense_delete(id) {
        confirmbox('gestion_depense_delete(' + id + ')')
    }

    function gestion_depense_delete(id) {
        $.ajax({
            type: "POST",
            async: false,
            data: {
                id: id
            },
            url: "<?php echo base_url() . 'finance/gestion_depense_delete'; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    ajaxview('<?php echo base_url(); ?>finance/gestion_depense');
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }
            }
        });
    }

    function gestion_depense_new() {
        ajaxpopupform("<?php echo base_url(); ?>finance/gestion_depense_new", false, false, "lg");
    }

    function gestion_depense_edit(id) {
        ajaxpopupform("<?php echo base_url(); ?>finance/gestion_depense_edit", false, false, "lg", 'id=' + id);
    }



</script>