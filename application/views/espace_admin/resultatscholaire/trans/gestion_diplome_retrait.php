<div id="sout_new_form_salaire" data-delete-current-staffile="false" data-have-profile-picture="<?php echo (isset($record) && $record->picture != "") ? $record->picture : ""; ?>" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('retraitdiplome'); ?></h3>
        <div class="vd_panel-menu">
            <div  class="menu entypo-icon" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>

    <form id="frm_soutenance_programmation" role="form" action="#" class="form-horizontal">
        <div style="margin-bottom: 0px;" class="tab-content">
            <div id="sout_new_general_info" class="tab-pane active"> 
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('filiere'); ?></label>
                            <div class="col-md-8 controls">
                                <input disabled value="<?php echo $soutenance->filiere ?>" type="text" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('niveau'); ?></label>
                            <div class="col-md-8 controls">
                                <input disabled value="<?php echo $soutenance->niveau ?>" type="text" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('etudiant'); ?> </label>
                            <div class="col-md-8 controls">
                                <input type="hidden" name="id" value="<?php echo $soutenance->id ?>"/>
                                <input disabled value="<?php echo $soutenance->matricule . ' | ' . $soutenance->nompren ?>" type="text" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('tel'); ?></label>
                            <div class="col-md-8 controls">
                                <input disabled value="<?php echo $soutenance->tel ?>" type="text" />
                            </div>
                        </div>
                    </div>
                    <div  class="col-xs-6 col-md-4">
                        <div style="padding-left: 15px;" class="form-group">
                            <a href="javascript:">
                                <div id="sout_new_imgpreviewcontenair" data-imgFolder = "" style="width: 175px; height: 175px; margin: 0; overflow: hidden;" class="thumbnail">
                                    <img  id="sout_new_img" style="width:170px; height: 170px;" alt="Image !!!" src="<?php if ($soutenance->picture != "") echo base_url() . "dbfiles/etudiant_profile/" . $soutenance->picture; ?>" />
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="panel widget light-widget panel-bd-top">
                            <div style="padding: 20px 0px 0px;" class="panel-body">
                                <div class="row">
                                    <div class="col-md-7">
                                        <div class="form-group">
                                            <label class="col-md-4 control-label"><?php echo $this->lang->line("datesoutenance"); ?></label>
                                            <div class="col-md-8 controls">
                                                <div class="input-group input-border"> 
                                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                                    <input disabled value="<?php echo $soutenance->dateSoutenance ?>" class="datepicker no-bd validate[required]]" type="text" placeholder="dd/mm/yyyy">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-md-4 control-label"><?php echo $this->lang->line("datererait"); ?></label>
                                            <div class="col-md-8 controls">
                                                <div class="input-group input-border"> 
                                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                                    <input value="<?php echo $soutenance->dateRetrait ?>" id="_datererait" name="datererait" class="datepicker no-bd validate[required]]" type="text" placeholder="dd/mm/yyyy">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <textarea id="soutenance_observation" name="observation_general" rows="3" class="width-100" placeholder="<?php echo $this->lang->line('observation'); ?>"><?php echo $soutenance->observation ?></textarea>
                                    </div>
                                </div>     
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    #sout_new_form_salaire .tab-pane{
        min-height: 300px !important;
    }
</style>
<script type="text/javascript">
    var ajax_img_data = null;
    jQuery(document).ready(function ($) {
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });

        var oTable = $("#dt_soutenance_jury").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                                        echo $this->session->userdata('language');
                                        ;
                                        ?>.js"},
            "iDisplayLength": 5,
            "aLengthMenu": [5, 10, 25, 50, 100],
            "sPaginationType": "full_numbers"
        });

        $("#frm_record_new_soutenance select").select2({allowClear: true});
        clear_select2error();

    });

    function soutenance_add_jury(me) {
        var oTable = $("#dt_soutenance_jury").dataTable();
        oTable.fnAddData([
            '<td><input name="nompren[]" type="text" /></td>',
            '<td><input name="role[]" type="text" /></td>',
            '<td><input name="email[]" type="text" /></td>',
            '<td><div class="ac width-100"><a href="javascript:"  onclick="soutenenane_del_row(this)" title ="<?php echo $this->lang->line('remove'); ?>" class="btn btn-xs btn-warning"><i class="fa fa-times"></i></a> </div>'
        ]);
    }

    function soutenenane_del_row(me) {
        var oTable = $("#dt_soutenance_jury").DataTable();
        oTable.row($(me).parents('tr'))
                .remove()
                .draw();
    }

    function conf_diplome_retrait_save() {
        if($('#_datererait').validationEngine("validate")) {
            confirmbox('diplome_retrait_save()');
        }
    }

    function diplome_retrait_save() {
        var myform = $("#frm_soutenance_programmation");
        wait();
        try {
            $.ajax({
                url: "<?php echo base_url(); ?>resultatscholaire/gestion_diplome_retrait_save",
                type: "post",
                async: false,
                data: new FormData(myform[0]),
                processData: false,
                contentType: false,
                success: function (data) {
                    unwait();
                    closepopupform();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        ajaxview('<?php echo base_url(); ?>resultatscholaire/gestion_diplome');
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
            unwait();
        }
    }

    function conf_soutenance_del_jury(me) {
        confirmbox('del_soutenance("' + $(me).attr('id') + '")');
    }

    function del_soutenance(meID) {
        var id = $("#" + meID).attr("data-id");
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/soutenance_jury_delete",
                data: {
                    id: id
                },
                success: function (data) {
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        var oTable = $("#dt_soutenance_jury").DataTable();
                        oTable.row($("#" + meID).parents('tr'))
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

    function conf_del_rapportsoutenance() {
        confirmbox('soutenance_delete_fichier_joint()');
    }

    function soutenance_delete_fichier_joint() {
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/soutenance_rapportsoutenance_delete",
                data: {
                    id: '<?php echo $soutenance->id ?>',
                    rapportsoutenance: '<?php echo $soutenance->rapportsoutenance; ?>'
                },
                success: function (data) {
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        $('#sout_btn_del_rapportsoutenance').remove();
                        $('#sout_rapportsoutenance').removeClass('hide')
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
        }
    }

</script>