<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('config_frais'); ?></h3>
    </div>

    <form id="frm_record_config_frais" role="form" action="#" class="form-horizontal">
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("filiere"); ?></label>
            <div class="col-sm-7 controls">
                <select onchange="config_frais_filiere()" id="config_frais_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                    <option></option>
                    <?php $rsfiliere->getSelectOption("description", $filiere); ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("niveau"); ?></label>
            <div class="col-sm-7 controls">
                <select onchange="config_frais_niveau()" id="config_frais_niveau" name="niveau" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                    <option></option>
                    <?php $rsniveau->getSelectOption("description", $niveau); ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("montant"); ?></label>
            <div class="col-sm-7 controls">
                <input class="validate[required]" value="<?php echo $montant ?>" type="text" id="config_frais_mnt" name="montant" placeholder="0.00">
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    jQuery(document).ready(function ($) {

        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
        $("#frm_record_config_frais select").select2({allowClear: true});
        clear_select2error();
    });
    
    function config_frais_conf_save() {
        if ($("#frm_record_config_frais").validationEngine("validate")) {
            confirmbox("config_frais_save()");
        }
    }

    function config_frais_save() {

        $.ajax({
            type: "POST",
            data: {
                filiere: $("#config_frais_filiere").val(),
                niveau: $("#config_frais_niveau").val(),
                montant: accounting.unformat($("#config_frais_mnt").val()),
            },
            url: "<?php echo base_url() . "generalite/config_frais_scolaire_save"; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>generalite/config_frais_scolaire');
                            closepopupform();
                            break;
                        default :
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                            break;
                    }
                } else {
                    // msgbox();
                }
            }
        });
    }

</script>