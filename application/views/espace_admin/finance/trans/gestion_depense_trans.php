<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-puzzle-piece"></i> 
            </span><?php echo $this->lang->line('gestiondepense'); ?></h3>
    </div>

    <form id="frm_autre_paie_effectuer" role="form" action="#" class="form-horizontal">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="col-md-4 control-label"><?php echo $this->lang->line('numpaie'); ?></label>
                    <div class="col-md-7 controls">
                        <input style="width:40%;" type="text" disabled="" placeholder="<?php echo $this->lang->line('autogene'); ?>" />
                        <input id="paie_eff_formno" name="formNo" style="width:58%;" class="validate[maxSize[16]]" type="text" value="<?php echo (isset($depense)) ? $depense->formNo : '/PE/' . date('Y') ?>"/>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="col-sm-4 control-label"><?php echo $this->lang->line('datedepense'); ?></label>
                    <div class="col-sm-7 controls">
                        <div class="input-group input-border"> 
                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                            <input id="depense_datedepense" value="<?php echo (isset($depense)) ? gl_format_date($depense->dateDepense) : date('d/m/Y') ?>" name="datedepense" class="datepicker no-bd validate[required]]" type="text" placeholder="dd/mm/yyyy">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-4 control-label"><?php echo $this->lang->line("libelle"); ?></label>
                    <div class="col-md-7 controls">
                        <textarea  id="depense_libelle" name="libelle" placeholder="<?php echo $this->lang->line("libelle"); ?>"><?php echo (isset($depense)) ? $depense->libelle : '' ?></textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-4 control-label"><?php echo $this->lang->line("beneficiaire"); ?></label>
                    <div class="col-md-7 controls">
                        <textarea  id="depense_beneficiaire" name="beneficiaire" placeholder="<?php echo $this->lang->line("beneficiaire"); ?>"><?php echo (isset($depense)) ? $depense->beneficiaire : '' ?></textarea>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="col-md-4 control-label"><?php echo $this->lang->line('typedepense'); ?></label>
                    <div class="col-md-7 controls">
                        <select onchange="display_bank_detail(this)" id="depnse_typedepense"  class="width-100 validate[requided]">
                            <?php $typedepense->getSelectOption("libelle", (isset($depense)) ? $depense->idTypedepense : 0 ); ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-4 control-label"><?php echo $this->lang->line('methodepaie'); ?></label>
                    <div class="col-md-7 controls">
                        <select onchange="ape_methodepaie_change()" id="ape_methodepaie" name="methodepaie" placeholder="<?php echo $this->lang->line("methodepaie"); ?>" class="validate[required] width-100">
                            <?php $rsmethodepaie->getSelectOption("libelle", (isset($depense)) ? $depense->idMethode:''); ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-4 control-label"><?php echo $this->lang->line('comptebank'); ?></label>
                    <div class="col-md-7 controls">
                        <select <?php echo (isset($depense) && $depense->idCompte > 0 ) ? '':'disabled' ?> id="ape_compte" name="compte"  class="width-100">
                            <option value=""></option>
                            <?php $rsbank->getSelectOption("compte",(isset($depense)) ? $depense->idCompte:'') ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-4 control-label"><?php echo $this->lang->line('reference'); ?></label>
                    <div class="col-md-7 controls">
                        <input <?php echo (isset($depense) && $depense->idCompte > 0 ) ? '':'disabled' ?> value="<?php echo (isset($depense)) ? $depense->reference:''; ?>" id="ape_reference"    name="reference" type="text" placeholder="<?php echo $this->lang->line('reference'); ?>" class="">
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-4 control-label"><?php echo $this->lang->line("montant"); ?></label>
                    <div class="col-md-7 controls">
                        <input value="<?php echo (isset($depense)) ? gl_format_number($depense->montant) : '' ?>" class="validate[required]" type="text" id="depense_montant" name="libelle" placeholder="0.00">
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        $("#depnse_typedepense, #ape_methodepaie, #ape_compte").select2();
        clear_select2error();
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
    });
    function conf_update_depense() {
        if ($("#frm_autre_paie_effectuer").validationEngine("validate")) {
            confirmbox("update_depense()");
        }
    }
    function conf_save_autre_paie() {
        if ($("#frm_autre_paie_effectuer").validationEngine("validate")) {
            confirmbox("save_depense()");
        }
    }

    function save_depense() {
        $.ajax({
            type: "POST",
            data: {
                formNo: $("#paie_eff_formno").val(),
                methodePaie: $("#ape_methodepaie").val(),
                compte: $("#ape_compte").val(),
                reference: $("#ape_reference").val(),
                type: $("#depnse_typedepense").val(),
                libelle: $("#depense_libelle").val(),
                beneficiaire: $("#depense_beneficiaire").val(),
                datedepense: $("#depense_datedepense").val(),
                montant: accounting.unformat($("#depense_montant").val()),
            },
            url: "<?php echo base_url() . "finance/gestion_depense_save"; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            closepopupform();
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>finance/gestion_depense');
                            break;
                        default :
                            closepopupform();
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                            break;
                    }
                } else {
                    notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                }
            }
        });
    }

    function update_depense() {
        $.ajax({
            type: "POST",
            data: {
                id: '<?php echo (isset($depense)) ? $depense->id : 0; ?>',
                formNo: $("#paie_eff_formno").val(),
                methodePaie: $("#ape_methodepaie").val(),
                compte: $("#ape_compte").val(),
                reference: $("#ape_reference").val(),
                type: $("#depnse_typedepense").val(),
                libelle: $("#depense_libelle").val(),
                beneficiaire: $("#depense_beneficiaire").val(),
                datedepense: $("#depense_datedepense").val(),
                montant: accounting.unformat($("#depense_montant").val()),
            },
            url: "<?php echo base_url() . "finance/gestion_depense_update"; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            closepopupform();
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>finance/gestion_depense');
                            break;
                        default :
                            closepopupform();
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                            break;
                    }
                } else {
                    notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                }
            }
        });
    }

    function ape_methodepaie_change() {
        if ($('#ape_methodepaie').val() > 1) {
            $('#ape_reference').prop('disabled', false);
            $('#ape_compte').prop('disabled', false);
        } else {
            $('#ape_reference').prop('disabled', true);
            $('#ape_compte').select2('val','').prop('disabled', true);
        }
    }

</script>