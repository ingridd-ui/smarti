<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-puzzle-piece"></i> 
            </span><?php echo $this->lang->line("autrepaiement"); ?>
        </h3>
    </div>

    <form id="frm_paiement_recu" role="form" action="#" class="form-horizontal">
        <div style="margin-bottom: 0px;" class="tab-content">
            <div id="payment_general_info" class="tab-pane active">
                <div class="row">
                    <div class="col-md-7">
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('numpaie'); ?></label>
                            <div class="col-md-7 controls">
                                <input style="width:40%;" type="text" disabled="" placeholder="<?php echo $this->lang->line('autogene'); ?>" />
                                <input id="apr_formNo" name="formNo" style="width:58%;" class="validate[maxSize[16]]" type="text" value="/APR/<?php echo date('Y') ?>"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line("date"); ?></label>
                            <div class="col-md-7 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input id="apr_date" name="date" value="<?php echo date('d/m/Y') ?>" class="datepicker no-bd validate[required]" type="text" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('typepaie'); ?></label>
                            <div class="col-md-7 controls">
                                <select id="apr_typepaie" name="typepaie" placeholder="<?php echo $this->lang->line("typepaie"); ?>" class="width-100 validate[required]">
                                    <option></option>
                                    <?php $rstypepaie->getSelectOption("libelle"); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('methodepaie'); ?></label>
                            <div class="col-md-7 controls">
                                <select onchange="apr_methodepaie_change()" id="apr_methodepaie" name="methodepaie" placeholder="<?php echo $this->lang->line("methodepaie"); ?>" class="validate[required] width-100">
                                    <?php $rsmethodepaie->getSelectOption("libelle"); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('comptebank'); ?></label>
                            <div class="col-md-7 controls">
                                <select disabled id="apr_compte" name="compte"  class="width-100">
                                    <option value=""></option>
                                    <?php $rsbank->getSelectOption("compte"); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('reference'); ?></label>
                            <div class="col-md-7 controls">
                                <input disabled id="apr_reference"  name="reference" type="text" placeholder="" class="">
                            </div>
                        </div>
                    </div>
                    <div style="padding-top:0px;" class="col-md-5 form-horizontal">
                        <div style="margin-bottom:5px;" class="form-group has-success col-md-12 no-padding">
                            <label class="control-label"><?php echo $this->lang->line('payeur'); ?></label>
                            <textarea  id="apr_payeur" name="payeur" placeholder="<?php echo $this->lang->line('payeur'); ?>" class="form-control width-100 validate[required, maxSize[64]]"></textarea>
                        </div>
                        <div style="margin-bottom:5px;" class="form-group has-success col-md-12 no-padding">
                            <label class="control-label"><?php echo $this->lang->line('description'); ?></label>
                            <textarea  style="height:90px;" id="apr_description" name="description" placeholder="<?php echo $this->lang->line('reglemetde'); ?>" class="form-control width-100 validate[required, maxSize[64]]"></textarea>
                        </div>
                        <div style="margin-bottom:5px;" class="form-group has-success col-md-12 no-padding">
                            <label class="control-label form-label" for="inputSuccess1"><?php echo $this->lang->line('montantrecu'); ?></label>
                            <input type="text" class="form-control ar validate[required, min[0]]" name="montant"  id="apr_montant" placeholder="0.00">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<style>
</style>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });

        $("#frm_paiement_recu select").select2({allowClear: true});
        clear_select2error();
    });
    
    function conf_save_autre_paiement() {
        if ($("#frm_versement_etudiant").validationEngine("validate")) {
            confirmbox("save_autre_paiement()");
        }
    }

    function save_autre_paiement() {
        wait();
        $.ajax({
            type: "POST",
            data: {
                date: $('#apr_date').val(),
                idType: $('#apr_typepaie').val(),
                description: $("#apr_description").val(),
                reference: $("#apr_reference").val(),
                methodepaie: $("#apr_methodepaie").val(),
                compte: $("#apr_compte").val(),
                formNo: $("#apr_formNo").val(),
                payeur: $("#apr_payeur").val(),
                montant: accounting.unformat($("#apr_montant").val())
            },
            url: "<?php echo base_url() . "finance/autre_paiement_recu_save"; ?>",
            success: function (data) {
                result = isjson(data);
                unwait();
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>finance/autre_paiement_recu');
                            closepopupform();
                            break;
                        default :
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                            break;
                    }
                } else {
                    $("#btnUpdate").button("reset");
                    notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                }
            }
        });
    }
    
    function apr_methodepaie_change(){
        if($('#apr_methodepaie').val()  > 1){
            $('#apr_reference').prop('disabled',false);
            $('#apr_compte').prop('disabled',false);
        } else {
            $('#apr_reference').prop('disabled',true);
            $('#apr_compte').select2('val','').prop('disabled',true);
        }
    }
    

</script>