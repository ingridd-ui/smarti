<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('RESSCHOLA'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('transaction'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('gestiondiplome'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('gestiondiplome'); ?>
    </h1>
    <!-- Table -->
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"><i class="fa fa-wrench"></i> <?php echo $this->lang->line('searchparam'); ?></h3>
            <div class="vd_panel-menu">
                <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
            </div>
        </div>
        <div class="panel-body" style="display: block; padding: 10px 0 0;">
            <div  class="tab-content mgbt-xs-20">
                <div id="tab_para" class="tab-pane active">
                    <form id="frm_diplome" role="form" action="#" class="form-horizontal">
                        <div style="margin-top: 10px;" class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("datesoutenance"); ?></label>
                                    <div class="col-md-8 controls">
                                        <div class="input-group input-border"> 
                                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                            <input value="<?php echo $dd ?>" id="datediplome_startdate" name="diplome_startdate" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("du"); ?> dd/mm/yyyy">
                                            <input value="<?php echo $df ?>" id="datediplome_enddate" name="diplome_enddate" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("aux"); ?> dd/mm/yyyy">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line('statut'); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="diplome_statut" name="statut" placeholder="<?php echo $this->lang->line("statut"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsStatut->getSelectOption("libelle", $statut); ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line('display_mode'); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="diplome_display_mode" name="niveau" placeholder="<?php echo $this->lang->line("display_mode"); ?>" class="validate[required] width-100">
                                            <option value="tabulaire"><?php echo $this->lang->line('tabulaire'); ?></option>
                                            <option value="pdf">PDF</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line('filiere'); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="diplome_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsfiliere->getSelectOption("description", $filiere); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line('niveau'); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="diplome_niveau" name="niveau" placeholder="<?php echo $this->lang->line("niveau"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsniveau->getSelectOption("description", $niveau); ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="panel-footer ar">
                <button onclick="diplome_recherche()" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
            </div>  
        </div>
    </div>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"><i class="fa fa-puzzle-piece"></i> </span><?php echo $this->lang->line('diplomeliste'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/gestion_diplome')" > <i class="fa fa-refresh"></i> </div>
                <div onclick="minimize(this)" data-redirect-link="<?php echo base_url(); ?>resultatscholaire/home" data-window-type="flatdiv" data-title="<?php echo $this->lang->line('soutenance'); ?>" class="menu entypo-icon"> <i class="fa fa-minus"></i> </div>
                <div  data-redirect-link="<?php echo base_url(); ?>resultatscholaire/home" onclick="closewindow(this)" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div class="width-100 text-right koriss-btn-action">
                <button onclick="diplome_attestation_parameter()" type="button" class="btn btn-primary"><i class="fa fa-gear"></i> <?php echo $this->lang->line('attestationadmisetting'); ?></button>
                <button onclick="conf_diplome_disponible()" class="btn btn-success"> <i class="fa fa-thumbs-o-up"></i> <?php echo $this->lang->line('diplomedisponible'); ?></button>
        </div>
        <!-- Table -->
        <?php
        if ($displaymode == 'pdf') {
            ?>
            <div id="report_engine_displayer" class="width-100 ks-rpt-contenair">
                <object style='width: 100%; height: 100%;' data='<?php echo $url ?>' type='application/pdf'> <p>Not found</p></object> 
            </div>
            <?php
        } else {
            ?>
            <div class="table-responsive">
                <table class="table table-hover" id="dt_diplome_list">
                    <thead>
                        <tr>
                            <th>
                                <?php echo $this->lang->line('etudiant'); ?>
                            </th>
                            <th class="ac" style="max-width: 70px;">
                                <?php echo $this->lang->line('notesoutenance'); ?>
                            </th>
                            <th class="ac" style="max-width: 70px;">
                                <?php echo $this->lang->line('noteclasse'); ?>
                            </th>
                            <th class="ac" style="max-width: 70px;">
                                <?php echo $this->lang->line('notefincycle'); ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('mention'); ?>
                            </th>
                            <th style="max-width: 200px;" class="ac">
                                <?php echo $this->lang->line('action'); ?>
                            </th>
                            <th style="max-width: 50px;" class="ac">
                                <input onchange="diplome_select_all(this)" type="checkbox" />
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($dataset) {
                            foreach ($dataset as $row) {
                                ?>
                                <tr class="<?php if ($row->idStatut == '8') {
                        echo 'danger';
                    } elseif ($row->idStatut == '9') {
                        echo'warning';
                    } else {
                        echo 'success';
                    } ?>">
                                    <td><?php echo $row->etudiant ?></td>
                                    <td class="ac"><?php echo $row->noteSoutenance ?></td>
                                    <td  class="ac"><?php echo $row->noteClasse ?></td>
                                    <td class="ac"><?php echo $row->moy_finale ?></td>
                                    <td><?php echo $row->mention ?></td>
                                    <td class="ac">
                                        <?php
                                        if (!is_null($row->rapportsoutenance) && $row->rapportsoutenance !== '') {
                                            ?>
                                            <a  class='btn btn-xs btn-info' href="<?php echo base_url() . 'resultatscholaire/diplome_download_file/' . $row->rapportsoutenance ?>" >  <i class='fa fa-download'></i> </a>
                                            <?php
                                        }
                                        if ($row->idStatut == 8) {
                                            ?>
                                            <button class='btn btn-xs btn-primary' title="<?php echo $this->lang->line('attestationadmisibilite'); ?>" onclick='gestion_diplome_attestation(<?php echo $row->id; ?>)'>  <i class='fa fa-file-text'></i> </button>
                                            <?php
                                        }
                                        if ($row->idStatut == 9) {
                                            ?>
                                            <button class='btn btn-xs btn-primary' data-id ="<?php echo $row->id; ?>" title="<?php echo $this->lang->line('retraitdiplome'); ?>" id="btn_reterait_<?php echo $row->id; ?>" onclick='retrait_deplome(this)'>  <i class='fa fa-graduation-cap'></i> </button>
                                            <?php
                                        }
                                        ?>
                                    </td>
                                    <td class="ac">
                                <?php
                                if ($row->idStatut == 8) {
                                    ?>
                                            <input value="<?php echo $row->id; ?>" class="diplome" type="checkbox" />
                                <?php } ?>
                                    </td>
                                </tr>
                    <?php
                }
            }
            ?>
                    </tbody>
                </table>
            </div>
            <?php
            }
        ?>
    </div>
</div> <!-- Main content end -->
<koriss class="hide" id="koriss_rpt_diplome_header">
    <div style="margin-bottom: 10px; background: #424242;" class="panel-heading">
        <h3 style="color: #FFF;" class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('gestiondiplome'); ?> / PDF</h3>
        <div style="margin-top: 20px; margin-right: 10px;" class="vd_panel-menu">
            <div  class="menu entypo-icon forbiden" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>
</koriss>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        if (!skipreadyfunction) {
            var oTable = $("#dt_diplome_list").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
echo $this->session->userdata('language');
;
?>.js"},
                "iDisplayLength": 5,
                "aLengthMenu": [5, 10, 25, 50, 100],
                "sPaginationType": "full_numbers"
            });

        }
        $("#frm_diplome select").select2({allowClear: true});
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
    });
    skipreadyfunction = true;
    
    function diplome_recherche() {
        var para = "search=1&&dd=" + $('#datediplome_startdate').val() + "&df=" + $('#datediplome_enddate').val() +
                "&displaymode=" + $('#diplome_display_mode').val() + "&statut=" + $('#diplome_statut').val() +
                "&filiere=" + $('#diplome_filiere').val() + "&niveau=" + $('#diplome_niveau').val();
        ajaxview("<?php echo base_url(); ?>resultatscholaire/gestion_diplome", null, para);
    }


    function gestion_diplome_attestation(id) {
        try {
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/gestion_diplome_attestation",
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
                                popupform($('#koriss_rpt_diplome_header').html() + '<div class="width-100 ks-rpt-contenair">' + result.view + '</div>', false, false, 'lg');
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

    function diplome_select_all(me) {
        var oTable = $("#dt_diplome_list").DataTable();
        if ($(me).is(':checked')) {
            $(oTable.rows().nodes()).find('.diplome').prop('checked', true);
        } else {
            $(oTable.rows().nodes()).find('.diplome').prop('checked', false);
        }
    }

    function diplome_attestation_parameter(me) {
        ajaxpopupform("<?php echo base_url(); ?>resultatscholaire/diplome_attestation_parameter", false, false, "me");
    }

    function conf_diplome_disponible() {
        if (get_selected_row()) {
            confirmbox('diplome_disponible()');
        }
    }

    function diplome_disponible() {
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/gestion_diplome_change_status",
                data: {
                    diplome: get_selected_row()
                },
                success: function (data) {
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        ajaxview('<?php echo base_url(); ?>resultatscholaire/gestion_diplome');
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {

        }
    }

    function get_selected_row() {
        var oTable = $("#dt_diplome_list").DataTable();
        //oTable.page.len(1000).draw();
        var firstime = true, dc = '[';
        $(oTable.rows().nodes()).find('.diplome').each(function () {
            var str = '';
            if (firstime) {
                firstime = false;
                str = ''
            } else {
                firstime = false;
                str = ','
            }
            var v = $(this).val();
            dc += str + '{"dip":"' + v + '"}';
        });
        dc += ']';
        if (!firstime) {
            return dc;
        } else {
            notify("<?php echo $this->lang->line('nonerowselected'); ?>", null, "warning");
            return false;
        }
    }

    function retrait_deplome(me) {
        ajaxpopupform("<?php echo base_url(); ?>resultatscholaire/gestion_diplome_retrait", false, false, "lg", 'id=' + $(me).attr('data-id'));
    }

</script>

