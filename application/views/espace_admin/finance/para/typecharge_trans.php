<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('typecharge'); ?>
        </h3>
    </div>
    <form id="frm_type_charge" role="form" action="#" class="form-horizontal">
        <input type="hidden" name="id" id="type_charge_id" value="<?php echo (isset($record)) ? $record->id : ""; ?>" />
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("libelle"); ?></label>
            <div class="col-sm-7 controls">
                <input class="validate[required, maxSize[64]]" data-code =""  value="<?php echo (isset($record)) ? $record->libelle : ""; ?>" type="text" id="type_charge_libelle" name="libelle" placeholder="<?php echo $this->lang->line("libelle"); ?>">
            </div>
        </div>
    </form>
</div>

<script type="text/javascript">
    function conf_update_type_charge() {
        if ($("#frm_type_charge").validationEngine("validate")) {
            confirmbox("type_charge_update()");
        }
    }
    
    function type_charge_update() {
        $.ajax({
            type: "POST",
            data: {
                id: $("#type_charge_id").val(),
                libelle: $("#type_charge_libelle").val()
            },
            url: "<?php echo base_url() . "finance/type_charge_update"; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            closepopupform();
                            break;
                        default :
                            closepopupform();
                            notify("<?php echo $this->lang->line('jsupdfail'); ?>", null, "error");
                            break;
                    }
                } else {
                    notify("<?php echo $this->lang->line('jsupdfail'); ?>", null, "error");
                }
            }
        });
    }
    
    function conf_save_type_charge() {
        if ($("#frm_type_charge").validationEngine("validate")) {
            confirmbox("save_type_charge()");
        }
    }
    
    function save_type_charge(){
      
         $.ajax({
            type: "POST",
            data: {
                libelle: $("#type_charge_libelle").val()
            },
            url: "<?php echo base_url() . "finance/type_charge_save"; ?>",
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