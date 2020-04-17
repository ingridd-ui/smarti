<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('diplome'); ?>
        </h3>
    </div>

    <form id="frm_diplome_new" role="form" action="#" class="form-horizontal">
        <div class="form-group">
            <label class="col-md-2 control-label"><?php echo $this->lang->line('filiere'); ?></label>
            <div class="col-md-10 controls">
                <input type="hidden" name="id" value="<?php echo $diplome->id; ?>" />
                <select onchange="nev_clear_matiere()" id="nev_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                    <option></option>
                    <?php $rsfiliere->getSelectOption("description", $diplome->idFiliere); ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-2 control-label"><?php echo $this->lang->line('niveau'); ?></label>
            <div class="col-md-10 controls">
                <select onchange="nev_clear_matiere()" id="nev_dernier_niveau" name="dernier_niveau" placeholder="<?php echo $this->lang->line("dernierniveau"); ?>" class="validate[required] width-100">
                    <option></option>
                    <?php $rsniveau->getSelectOption("description", $diplome->idNiveau); ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-2 control-label"><?php echo $this->lang->line("libelle"); ?></label>
            <div class="col-sm-10 controls">
                <input value="<?php echo $diplome->libelle ?>" class="validate[required, maxSize[255]]" type="text" id="diplome_libelle" name="libelle" placeholder="<?php echo $this->lang->line("libelle"); ?>">
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="panel widget light-widget panel-bd-top">
                    <div class="panel-heading bordered">
                        <h3 class="panel-title"><?php echo $this->lang->line('niveauavalider'); ?></h3>
                        <div class="vd_panel-menu">
                            <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                            <div class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
                            <div onclick="diplome_display_add_row()" class="menu entypo-icon"> <i class="fa fa-plus"></i> </div>
                        </div>
                        <!-- vd_panel-menu --> 
                    </div>
                    <div class="panel-body table-responsive" style="display: block; padding: 0;">
                        <table class="table table-bordered table-hover" id="dt_liste_niveau">
                            <thead>
                                <tr>
                                    <th><?php echo $this->lang->line('niveau'); ?></th>
                                    <th class="ac" style="width: 50px;"><?php echo $this->lang->line('action'); ?></th>
                                </tr>
                            </thead>
                            <tbody id="tbody_liste_niveau">
                                <tr>
                                    <td>
                                        <select id="diplome_niveau" name="niveau" placeholder="<?php echo $this->lang->line("niveau"); ?>" class="validate[required] width-100">
                                            <?php $rsniveau->getSelectOption("description"); ?>
                                        </select>
                                    </td>
                                    <td class="ac">
                                        <button onclick="diplome_insert_row(this)" title="<?php echo $this->lang->line('niveau'); ?>" class="btn btn-primary btn-sm" type="button"><i class="fa fa-plus"></i> <?php echo $this->lang->line("insert"); ?></button>
                                    </td>
                                </tr>
                                <?php
                                if ($lst_niveau) {
                                    foreach ($lst_niveau as $row) {
                                        ?>
                                        <tr id="tr_niv_<?php echo $row->id ?>">
                                            <td><input type="hidden" name="niveau[]" value="<?php echo $row->id; ?>" /><?php echo $row->description; ?></td>
                                            <td class="ac"><button onclick="row_delete_(this)" type="button" class="btn btn-xs btn-warning"><i class="fa fa-times"></i></button></td>
                                        </tr>
                                        <?php
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        $("#frm_diplome_new select").select2();
        clear_select2error();
    });

    function diplome_insert_row() {
        if (!$('#tr_niv_' + $('#diplome_niveau').val()).length && $('#diplome_niveau').val() > 0) {
            $('#tbody_liste_niveau').append('<tr id="tr_niv_' + $('#diplome_niveau').val() + '"><td><input type="hidden" name="niveau[]" value="' + $('#diplome_niveau').val() + '" />' + $('#diplome_niveau option:selected').text()
                    + '</td><td class="ac"><button onclick="row_delete_(this)" type="button" class="btn btn-xs btn-warning"><i class="fa fa-times"></i></button></td></tr>');
        }
    }

    function row_delete_(me) {
        $(me).parents('tr').remove();
    }

    function conf_update_diplome() {
        if ($("#frm_diplome_new").validationEngine("validate")) {
            confirmbox("update_diplome()");
        }
    }

    function update_diplome(target) {
        var avatarForm = $("#frm_diplome_new");
        ajax_data = new FormData(avatarForm[0]);
        try {
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>generalite/titre_diplome_update",
                type: "post",
                async: false,
                data: ajax_data,
                processData: false,
                contentType: false,
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    closepopupform();
                    ajaxview('<?php echo base_url(); ?>generalite/titre_diplome');
                    notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                }
            })
        } catch (err) {
            closepopupform();
            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
        }
    }

</script>