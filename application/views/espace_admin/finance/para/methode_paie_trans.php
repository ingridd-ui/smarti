<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('methodepaie'); ?></h3>
    </div>

    <form id="frm_methode_paie" role="form" methode_paie="#" class="form-horizontal">
        <div class="form-group">
            <label class="col-md-3 control-label"><?php echo $this->lang->line("libelle"); ?></label>
            <div class="col-md-9 controls">
                <input class="validate[required, maxSize[128]]" type="text" id="methode_paie_libelle" name="libelle" placeholder="<?php echo $this->lang->line("libelle"); ?>">
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">

    function conf_save_methode_paie() {
        if ($("#frm_methode_paie").validationEngine("validate")) {
            confirmbox("save_methode_paie()");
        }
    }
    
    function save_methode_paie(){
        $.ajax({
            type: "POST",
            data: {
                libelle: $("#methode_paie_libelle").val()
            },
            url: "<?php echo base_url() . "finance/methode_paiement_save"; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            closepopupform();
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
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
    



</script>