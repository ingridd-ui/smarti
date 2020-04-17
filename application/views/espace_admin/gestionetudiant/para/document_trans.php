<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('typedocument'); ?></h3>
    </div>
    <form id="frm_record" role="form" action="#" class="form-horizontal">
        <input type="hidden" name="recordID" id="recordID" value="<?php echo (isset($recordID)) ? $recordID : "newrecord"; ?>" />
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("description"); ?></label>
            <div class="col-sm-7 controls">
                <input class="validate[required,funcCall[validatedescription], maxSize[32]]" data-code ="" data-oldvalue="<?php echo (isset($description)) ? $description : ""; ?>" value="<?php echo (isset($description)) ? $description : ""; ?>" type="text" id="paradescription" name="paradescription" placeholder="<?php echo $this->lang->line("description"); ?>">
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    function confUpdateRecord() {
        if ($("#paradescription").val() == $("#paradescription").attr("data-oldvalue")) {
            closepopupform();
            return false;
        }
        if ($("#frm_record").validationEngine("validate")) {
            confirmbox("updateRecord()");
        }
    }
    function updateRecord() {

        $.ajax({
            type: "POST",
            data: {
                code: $("#recordID").val(),
                description: $("#paradescription").val()
            },
            url: "<?php echo base_url() . "gestionetudiant/update_document"; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            var v = $("#paradescription").val();
                            closepopupform();
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            var md = $("#document_rec_datatable").attr("currentEdit");
                            $("#"+md).attr("data-desc",v);
                            $("#"+md).parent().parent().find("td:eq(1)").text(v);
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
    
    function ajax_validatedescription() {
         var re = "";
        $.ajax({
            type: "POST",
            async: false,
            data: {
                target: "<?php echo md5('document') ?>",
                value: $("#paradescription").val()
            },
            url: "<?php echo base_url() . 'gestionetudiant/validateDescription'; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    re = $.trim(result.status);
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }
            }
        });
        return re;
    }
    
    function validatedescription() {
        if ( ajax_validatedescription() == "exist") {
            return "<?php echo $this->lang->line('jserrdocumenttypetionexist'); ?>";
        }
    }
    
    function confSavenewrecord() {
        if ($("#frm_record").validationEngine("validate")) {
            confirmbox("savenewrecord()");
        }
    }
    
    function savenewrecord(){
      
         $.ajax({
            type: "POST",
            data: {
                description: $("#paradescription").val()
            },
            url: "<?php echo base_url() . "gestionetudiant/savenew_document"; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            var v = $("#paradescription").val();
                            closepopupform();
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            break;
                        case "fail-duplicate":
                            closepopupform();
                            notify("<?php echo $this->lang->line('jserrdocumenttypetionexist'); ?>", null, "warning");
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