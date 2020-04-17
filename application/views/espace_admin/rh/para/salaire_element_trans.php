<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('elementsalaire'); ?></h3>
    </div>

    <form id="frm_record_elementsalaire" role="form" action="#" class="form-horizontal">
        <input type="hidden" name="recordID" id="recordID" value="<?php echo (isset($recordID)) ? $recordID : "newrecord"; ?>" />
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("description"); ?></label>
            <div class="col-sm-7 controls">
                <input class="validate[required,funcCall[validatedescription], maxSize[64]]" data-code ="" data-oldvalue="<?php echo (isset($description)) ? $description : ""; ?>" value="<?php echo (isset($description)) ? $description : ""; ?>" type="text" id="paradescription" name="paradescription" placeholder="<?php echo $this->lang->line("description"); ?>">
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line('type'); ?></label>
            <div class="col-sm-7 controls">
                <div class="vd_radio radio-success">
                            <input <?php if (isset($type) && $type == 1)  echo "checked"; ?> type="radio" checked value="1" id="type_debit" name="type">
                            <label for="type_debit"> <?php echo $this->lang->line('revenuplus'); ?> </label>
                            <input <?php if (isset($type) && $type == -1)  echo "checked"; ?>  type="radio" value="-1" id="type_credit" name="type">
                            <label for="type_credit"> <?php echo $this->lang->line('retenumoin'); ?> </label>
                          </div>
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    
    function confUpdateRecord_element_salaire() {
        if ($("#frm_record_elementsalaire").validationEngine("validate")) {
            confirmbox("updateRecord_elementsalaire()");
        }
    }
    function updateRecord_elementsalaire() {
        var type = $("input[name=type]:checked").val();
        $.ajax({
            type: "POST",
            data: {
                target_code: $("#recordID").val(),
                description: $("#paradescription").val(),
                type : type
            },
            url: "<?php echo base_url() . "resourcehumaine/update_elemet_salaire"; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            var v = $("#paradescription").val();
                            closepopupform();
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>resourcehumaine/element_salaire');
                            break;
                        case "fail-duplicate":
                            closepopupform();
                            notify("<?php echo $this->lang->line('jsoccupationupdfailduplicate'); ?>", null, "warning");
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
    
   function validatedescription() {
        if (ajax_validatedescription()== "exist") {
            return "<?php echo $this->lang->line('duplicationnotallowed'); ?>";
        }
    }
    
    function ajax_validatedescription() {
         var re = "";
        $.ajax({
            type: "POST",
            async: false,
            data: {
                target: "<?php echo md5('elementsalaire') ?>",
                value: $("#paradescription").val(),
                code: "<?php echo (isset($recordID)) ? $recordID : "-1"; ?>",
            },
            url: "<?php echo base_url() . 'resourcehumaine/validateDescription'; ?>",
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
    
    function confSavenewrecord_elementsalaire() {
        if ($("#frm_record_elementsalaire").validationEngine("validate")) {
            confirmbox("savenewrecord_elementsalaire()");
        }
    }
    
    function savenewrecord_elementsalaire(){
        var type = $("input[name=type]:checked").val();
         $.ajax({
            type: "POST",
            data: {
                description: $("#paradescription").val(),
                type:type
            },
            url: "<?php echo base_url() . "resourcehumaine/savenew_elemet_salaire"; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            
                            if($("#elementsalaire_leaveandrefresh").is(":checked")){
                                closepopupform();
                                ajaxview('<?php echo base_url(); ?>resourcehumaine/element_salaire');
                            }else{
                                $("#paradescription").val("");
                            }
                            break;
                        case "fail-duplicate":
                            notify("<?php echo $this->lang->line('duplicationnotallowed'); ?>", null, "warning");
                            break;
                        default :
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