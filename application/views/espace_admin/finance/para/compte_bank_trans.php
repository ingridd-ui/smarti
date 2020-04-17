<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('comptebank'); ?></h3>
    </div>

    <form id="frm_record_compte_bank" role="form" action="#" class="form-horizontal">
        <input type="hidden" name="recordID" id="recordID" value="<?php echo (isset($record)) ? $record->id : ""; ?>" />
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("bank"); ?></label>
            <div class="col-sm-7 controls">
                <input class="validate[required, maxSize[32]]" value="<?php echo (isset($record)) ? $record->bank : ""; ?>" type="text" id="bank" name="bank" placeholder="<?php echo $this->lang->line("bank"); ?>">
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("numcompte"); ?></label>
            <div class="col-sm-7 controls">
                <input class="validate[required,maxSize[32]]" value="<?php echo (isset($record)) ? $record->compteNumber : ""; ?>" type="text" id="numcompte" name="numcompte" placeholder="<?php echo $this->lang->line("numcompte"); ?>">
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("dateouverture"); ?></label>
            <div class="col-sm-7 controls">
                <div class="input-group input-border"> 
                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                    <input id="dateouverture" name="dateouverture" class="datepicker no-bd validate[required]]" type="text" value="<?php echo (isset($record)) ? gl_format_date($record->dateOuverture) : ""; ?>" placeholder="<?php echo $this->lang->line('dateouverture'); ?>">

                </div>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("soldeinitiale"); ?></label>
            <div class="col-sm-7 controls">
                <input class="validate[required]" <?php echo (isset($record)) ? "disabled" : ""; ?> value="<?php echo (isset($record)) ? $record->soldeInitiale : ""; ?>" type="text" id="soldeinitiale" name="soldeinitiale" placeholder="<?php echo $this->lang->line("soldeinitiale"); ?>">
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
    });

    function cptbank_leaveandrefresh() {
        if ($("#cptbank_leaveandrefresh").is(":checked")) {
            if ($("#comptebank_rec_datatable").length) {
                ajaxview('<?php echo base_url(); ?>finance/compte_bank_list');
            }
            closepopupform();
        }
    }

    function confUpdateRecord_cpteBank() {
        if ($("#frm_record_compte_bank").validationEngine("validate")) {
            confirmbox("updateRecord_cptebank()");
        }
    }
    function updateRecord_cptebank() {
        $.ajax({
            type: "POST",
            data: {
                targetcode: "<?php echo (isset($record)) ? $record->id : ""; ?>",
                bank: $("#bank").val(),
                compteNumber: $("#numcompte").val(),
                dateOuverture: $("#dateouverture").val(),
            },
            url: "<?php echo base_url() . "finance/update_comptebank"; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>finance/compte_bank_list');
                            closepopupform();
                            //cptbank_leaveandrefresh();
                            break;
                        case "fail-duplicate":
                            notify("<?php echo $this->lang->line('jserr_cptebankexist'); ?>", null, "warning");
                            // cptbank_leaveandrefresh();
                            break;
                        default :
                            notify("<?php echo $this->lang->line('jsupdfail'); ?>", null, "error");
                            // cptbank_leaveandrefresh();
                            break;
                    }
                } else {
                    notify("<?php echo $this->lang->line('jsupdfail'); ?>", null, "error");
                }
            }
        });
    }

    function confSavenewrecord_cptbank() {
        if ($("#frm_record_compte_bank").validationEngine("validate")) {
            confirmbox("savenewrecord()");
        }
    }

    function savenewrecord() {

        $.ajax({
            type: "POST",
            data: {
                bank: $("#bank").val(),
                compteNumber: $("#numcompte").val(),
                dateOuverture: $("#dateouverture").val(),
                soldeInitiale: accounting.unformat($("#soldeinitiale").val())
            },
            url: "<?php echo base_url() . "finance/savenew_comptebank"; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            cptbank_leaveandrefresh();
                            break;
                        case "fail-duplicate":
                            cptbank_leaveandrefresh();
                            notify("<?php echo $this->lang->line('jserr_cptebankexist'); ?>", null, "warning");
                            break;
                        default :
                            cptbank_leaveandrefresh();
                            notify("<?php echo $this->lang->line('jsupdfail'); ?>", null, "error");
                            break;
                    }
                } else {
                    // msgbox();
                }
            }
        });
    }

</script>