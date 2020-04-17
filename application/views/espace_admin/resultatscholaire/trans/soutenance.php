<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('RESSCHOLA'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('transaction'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('gestion_soutenance'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('dmdesoutenance'); ?>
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
                <div id="tab_list_soutenance" class="tab-pane active">
                    <form role="form" action="#" class="form-horizontal">
                        <div style="margin-top: 10px;" class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("datedmde"); ?></label>
                                    <div class="col-md-8 controls">
                                        <div class="input-group input-border"> 
                                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                            <input value="<?php echo $dd_dmde ?>" id="datedmde_startdate" name="soutenance_startdate" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("du"); ?> dd/mm/yyyy">
                                            <input value="<?php echo $df_dmde ?>" id="datedmde_enddate" name="soutenance_enddate" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("aux"); ?> dd/mm/yyyy">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("datesoutenance"); ?></label>
                                    <div class="col-md-8 controls">
                                        <div class="input-group input-border"> 
                                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                            <input value="<?php echo $dd_soutenance ?>" id="datesoutenance_startdate" name="soutenance_startdate" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("du"); ?> dd/mm/yyyy">
                                            <input value="<?php echo $df_soutenance ?>" id="datesoutenance_enddate" name="soutenance_enddate" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("aux"); ?> dd/mm/yyyy">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line('display_mode'); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="soutenance_display_mode" name="niveau" placeholder="<?php echo $this->lang->line("display_mode"); ?>" class="validate[required] width-100">
                                            <option value="tabulaire"><?php echo $this->lang->line('tabulaire'); ?></option>
                                            <option value="pdf">PDF</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line('statut'); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="soutenance_statut" name="statut" placeholder="<?php echo $this->lang->line("statut"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsStatut->getSelectOption("libelle", $statut); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line('filiere'); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="soutenance_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsfiliere->getSelectOption("description", $filiere); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line('niveau'); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="soutenance_niveau" name="niveau" placeholder="<?php echo $this->lang->line("niveau"); ?>" class="validate[required] width-100">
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
                <button onclick="soutenance_recherche()" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
            </div>  
        </div>
    </div>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon">
                    <i class="fa fa-puzzle-piece"></i>
                </span><?php echo $this->lang->line('soutenancelist'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/soutenance_list')" > <i class="fa fa-refresh"></i> </div>
                <div class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>
                <div  class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div class="width-100 text-right koriss-btn-action">
            <button onclick="soutenance_new()" class="btn btn-primary"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('newdmdesoutenance'); ?></button>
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
                <table class="table table-hover" id="soutenance_datatable">
                    <thead>
                        <tr>
                            <th class="ac">#</th>
                            <th>
                                <?php echo $this->lang->line('datedmde'); ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('etudiant'); ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('datesoutenance'); ?>
                            </th>
                            <th class="ac">
                                <?php echo $this->lang->line('notesoutenance'); ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('statut'); ?>
                            </th>
                            <th style="max-width: 200px;" class="ac">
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
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $row->dateDemande ?></td>
                                    <td><?php echo $row->etudiant ?></td>
                                    <td><?php echo $row->dateSoutenance ?></td>
                                    <td class="ac"><?php echo $row->noteSoutenance ?></td>
                                    <td><?php echo $row->statut ?></td>
                                    <td class="ac">
                                        <?php
                                        switch ($row->idStatut) {
                                            case 1:
                                                ?>
                                                <button class='btn btn-xs btn-success' data-id ="<?php echo $row->id; ?>" title="<?php echo $this->lang->line('confirm_demande'); ?>" id="confirm_dmde_<?php echo $row->id; ?>" onclick='soutenance_conf_confirm(<?php echo $row->id; ?>)'>  <i class='fa fa-thumbs-o-up'></i> </button>
                                                <button class='btn btn-xs btn-primary' data-id ="<?php echo $row->id; ?>" title="<?php echo $this->lang->line('edit_demande'); ?>" id="edit_dmde_<?php echo $row->id; ?>" onclick='soutenance_edit(this)'>  <i class='fa fa-pencil'></i> </button>
                                                <button class='btn btn-xs btn-danger' data-id ="<?php echo $row->id; ?>" title="<?php echo $this->lang->line('delete_demande'); ?>" data-rapport="<?php echo $row->rapportsoutenance ?>" id="delete_dmde_<?php echo $row->id; ?>" onclick='soutenance_confdel(this)'>  <i class='fa fa-trash-o'></i> </button>
                                                <?php
                                                break;
                                            case 2:
                                            case 3:
                                                ?>
                                                <button class='btn btn-xs btn-success' data-id ="<?php echo $row->id; ?>" title="<?php echo $this->lang->line('confirm_pgrmesoutenance'); ?>" id="confirm_prg_<?php echo $row->id; ?>" data-date="<?php echo $row->dateSoutenance; ?>" onclick='programmation_conf_confirm(this)'>  <i class='fa fa-thumbs-o-up'></i> </button>
                                                <button class='btn btn-xs btn-primary' data-id ="<?php echo $row->id; ?>" title="<?php echo $this->lang->line('pgrmesoutenance'); ?>" id="pgme_sout_<?php echo $row->id; ?>" onclick='soutenance_programmation(this)'>  <i class='fa fa-calendar'></i> </button>
                                                <?php
                                                break;
                                            case 4:
                                            case 5:
                                                ?>
                                                <button class='btn btn-xs btn-success' data-id ="<?php echo $row->id; ?>" title="<?php echo $this->lang->line('confirm_note_soutenance'); ?>" id="confirm_note_<?php echo $row->id; ?>" data-note="<?php echo $row->noteSoutenance; ?>" onclick='note_conf_confirm(this)'>  <i class='fa fa-thumbs-o-up'></i> </button>
                                                <button class='btn btn-xs btn-primary' data-id ="<?php echo $row->id; ?>" title="<?php echo $this->lang->line('notesoutenance'); ?>" id="note_sout_<?php echo $row->id; ?>" onclick='note_de_soutenance(this)'>  <i class='fa fa-tag'></i> </button>
                                                <?php
                                                break;
                                            case 6:
                                                ?>
                                                <button class='btn btn-xs btn-success' data-id ="<?php echo $row->id; ?>" title="<?php echo $this->lang->line('confirm_caculernotefincycle'); ?>" id="confirm_mf_<?php echo $row->id; ?>" data-mf="<?php echo $row->moy_finale; ?>" onclick='mf_conf_confirm(this)'>  <i class='fa fa-thumbs-o-up'></i> </button>
                                                <button class='btn btn-xs btn-primary' data-id ="<?php echo $row->id; ?>" title="<?php echo $this->lang->line('caculernotefincycle'); ?>" id="note_sout_<?php echo $row->id; ?>" onclick='caculernotefincycle(this)'>  <i class='fa fa-graduation-cap'></i> </button>
                                                <?php
                                                break;
                                            case 7:
                                                ?>
                                                <button class='btn btn-xs btn-success' data-id ="<?php echo $row->id; ?>" title="<?php echo $this->lang->line('confirm_caculernotefincycle'); ?>" id="confirm_mf_<?php echo $row->id; ?>" data-mf="<?php echo $row->moy_finale; ?>" onclick='mf_conf_confirm(this)'>  <i class='fa fa-thumbs-o-up'></i> </button>
                                                <button class='btn btn-xs btn-primary' data-id ="<?php echo $row->id; ?>" title="<?php echo $this->lang->line('caculernotefincycle'); ?>" id="note_edit_sout_<?php echo $row->id; ?>" onclick='edit_notefincycle(this)'>  <i class='fa fa-graduation-cap'></i> </button>
                                                <?php
                                                break;
                                            default:
                                                break;
                                        }

                                        if (!is_null($row->rapportsoutenance) && $row->rapportsoutenance !== '') {
                                            ?>
                                            <a  class='btn btn-xs btn-info' href="<?php echo base_url() . 'resultatscholaire/soutenance_download_file/' . $row->rapportsoutenance ?>" >  <i class='fa fa-download'></i> </a>
                                            <?php
                                        }
                                        ?>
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

<script type="text/javascript">
    jQuery(document).ready(function ($) {
        if (!skipreadyfunction) {
            var oTable = $("#soutenance_datatable").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
        echo $this->session->userdata('language');
        ;
        ?>.js"},
                "iDisplayLength": 25,
                "aLengthMenu": [25, 50, 100, 1000],
                "sPaginationType": "full_numbers"
            });

        }
        $("#tab_list_soutenance select").select2({allowClear: true});
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
    });
    skipreadyfunction = true;

    function soutenance_recherche() {
        var para = "search=1&dd_dmde=" + $('#datedmde_startdate').val() + "&df_dmde=" + $('#datedmde_enddate').val() +
                "&1&dd_soutenance=" + $('#datesoutenance_startdate').val() + "&df_soutenance=" + $('#datesoutenance_enddate').val() +
                "&displaymode=" + $('#soutenance_display_mode').val() + "&statut=" + $('#soutenance_statut').val() +
                "&filiere=" + $('#soutenance_filiere').val() + "&niveau=" + $('#soutenance_niveau').val();
        ajaxview("<?php echo base_url(); ?>resultatscholaire/soutenance_list", null, para);
    }

    function soutenance_new() {
        ajaxpopupform("<?php echo base_url(); ?>resultatscholaire/soutenance_new", false, false, "lg");
    }

    function soutenance_confdel(me) {
        confirmbox("soutenance_del_record('#" + $(me).attr("id") + "')");
    }

    function soutenance_del_record(btn) {
        var id = $(btn).attr("data-id"), rapport = $(btn).attr("data-rapport");
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/soutenance_delete",
                data: {
                    id: id,
                    rapport: rapport
                },
                success: function (data) {
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        var oTable = $("#soutenance_datatable").DataTable();
                        oTable.row($(btn).parents('tr'))
                                .remove()
                                .draw();
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {

        }
    }

    function soutenance_conf_confirm(id) {
        confirmbox('soutenance_confirm(' + id + ')');
    }

    function soutenance_confirm(id) {
        wait();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/soutenance_change_statut",
                data: {
                    id: id,
                    statut: 2
                },
                success: function (data) {
                    unwait();
                    var result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        ajaxview('<?php echo base_url(); ?>resultatscholaire/soutenance_list');
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            notify(err, null, "error");
        }
    }

    function soutenance_edit(me) {
        ajaxpopupform("<?php echo base_url(); ?>resultatscholaire/soutenance_edit", false, false, "lg", 'id=' + $(me).attr('data-id'));
    }

    function soutenance_programmation(me) {
        ajaxpopupform("<?php echo base_url(); ?>resultatscholaire/soutenance_programmation", false, false, "lg", 'id=' + $(me).attr('data-id'));
    }

    function programmation_conf_confirm(me) {
        date_ = $(me).attr('data-date');
        if (date_ == '') {
            notify("<?php echo $this->lang->line('dateprog404'); ?>", null, "warning");
        } else {
            confirmbox('programmation_confirm("#' + $(me).attr('id') + '")');
        }
    }

    function programmation_confirm(btn) {
        wait();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/soutenance_change_statut",
                data: {
                    id: $(btn).attr('data-id'),
                    statut: 4
                },
                success: function (data) {
                    unwait();
                    var result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        ajaxview('<?php echo base_url(); ?>resultatscholaire/soutenance_list');
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            notify(err, null, "error");
        }
    }

    function note_de_soutenance(me) {
        ajaxpopupform("<?php echo base_url(); ?>resultatscholaire/note_soutenance", false, false, "lg", 'id=' + $(me).attr('data-id'));
    }

    function note_conf_confirm(me) {
        note = $(me).attr('data-note');
        if (note == '') {
            notify("<?php echo $this->lang->line('notesout404'); ?>", null, "warning");
        } else {
            confirmbox('note_confirm("#' + $(me).attr('id') + '")');
        }
    }

    function note_confirm(me) {
        wait();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/soutenance_change_statut",
                data: {
                    id: $(me).attr('data-id'),
                    statut: 6
                },
                success: function (data) {
                    unwait();
                    var result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        ajaxview('<?php echo base_url(); ?>resultatscholaire/soutenance_list');
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            notify(err, null, "error");
        }
    }

    function caculernotefincycle(me) {
        ajaxpopupform("<?php echo base_url(); ?>resultatscholaire/soutenance_moyenne_fin_cycle", false, false, "lg", 'id=' + $(me).attr('data-id'));
    }

    function edit_notefincycle(me) {
        ajaxpopupform("<?php echo base_url(); ?>resultatscholaire/soutenance_moyenne_fin_cycle_edit", false, false, "lg", 'id=' + $(me).attr('data-id'));
    }

    function mf_conf_confirm(me) {
        var mf = $(me).attr('data-mf');
        if (mf == '') {
            notify("<?php echo $this->lang->line('mfc404'); ?>", null, "warning");
        } else {
            confirmbox('mf_confirm("#' + $(me).attr('id') + '")');
        }
    }

    function mf_confirm(me) {
        wait();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/soutenance_change_statut",
                data: {
                    id: $(me).attr('data-id'),
                    statut: 8
                },
                success: function (data) {
                    unwait();
                    var result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        ajaxview('<?php echo base_url(); ?>resultatscholaire/soutenance_list');
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            notify(err, null, "error");
        }
    }

</script>

