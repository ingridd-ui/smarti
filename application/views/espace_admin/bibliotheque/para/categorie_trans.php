<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('categorie'); ?></h3>
    </div>

    <form id="frm_categorie" role="form" action="#" class="form-horizontal">
        <input type="hidden" name="id" id="categorie_id" value="<?php echo (isset($record)) ? $record->id : ""; ?>" />
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("libelle"); ?></label>
            <div class="col-sm-7 controls">
                <input class="validate[required, maxSize[64]]" data-code =""  value="<?php echo (isset($record)) ? $record->libelle : ""; ?>" type="text" id="categorie_libelle" name="libelle" placeholder="<?php echo $this->lang->line("libelle"); ?>">
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    function conf_update_categorie() {
        if ($("#frm_categorie").validationEngine("validate")) {
            confirmbox("categorie_update()");
        }
    }
    function categorie_update() {

        $.ajax({
            type: "POST",
            data: {
                id: $("#categorie_id").val(),
                libelle: $("#categorie_libelle").val()
            },
            url: "<?php echo base_url() . "bibliotheque/categorie_update"; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            var v = $("#paradescription").val();
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            closepopupform();
                            break;
                        case "fail-duplicate":
                            closepopupform();
                            notify("<?php echo $this->lang->line('jsoccupationupdfailduplicate'); ?>", null, "warning");
                            break;
                        default :
                            closepopupform();
                            notify("<?php echo $this->lang->line('jsoccupationupdfail'); ?>", null, "error");
                            break;
                    }
                } else {
                    notify("<?php echo $this->lang->line('jsupdfail'); ?>", null, "error");
                }
            }
        });
    }
    
    function conf_save_categorie() {
        if ($("#frm_categorie").validationEngine("validate")) {
            confirmbox("save_categorie()");
        }
    }
    
    function save_categorie(){
      
         $.ajax({
            type: "POST",
            data: {
                libelle: $("#categorie_libelle").val()
            },
            url: "<?php echo base_url() . "bibliotheque/categorie_save"; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            var v = $("#paradescription").val();
                            closepopupform();
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            break;
                        default :
                            closepopupform();
                            notify("<?php echo $this->lang->line('jsupdfail'); ?>", null, "error");
                            break;
                    }
                } else {
                    notify("<?php echo $this->lang->line('jsnewfail'); ?>", null, "error");
                }
            }
        });
    }
    



</script>