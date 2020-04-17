<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('evaluationedit'); ?></h3>
    </div>
     <form id="_avatar_form" class="avatar-form" action="<?php echo base_url(); ?>general/imgresizer_upload" enctype="multipart/form-data" method="post">
         <input type="hidden" name="target_code" id="target_code_" value="<?php echo (isset($target)) ? $target : ""; ?>"/>
         <input onchange="conf_add_new_file()" style="display: none"  class="avatar-input" id="__avatarInput" name="avatar_file" type="file">
     </form>
    <form id="frm_record" data-target="<?php echo (isset($target)) ? $target : ""; ?>" role="form" action="#" class="form-horizontal">
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("datecomposition"); ?></label>
            <div class="col-sm-7 controls">
                <div class="input-group input-border"> 
                <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                <input id="datecomposition" name="datecomposition" class="datepicker no-bd validate[required]]" type="text" value="<?php echo (isset($datecom)) ? $datecom : ""; ?>" placeholder="dd/mm/yyyy">
            </div>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("codeevaluation"); ?></label>
            <div class="col-sm-7 controls">
                <input class="validate[required,maxSize[16],funcCall[validate_code]]" value="<?php echo (isset($codeev)) ? $codeev : ""; ?>" type="text" id="codeevaluation" name="codeevaluation" placeholder="<?php echo $this->lang->line("codeevaluation"); ?>">
            </div>
        </div>
         <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("classe"); ?></label>
            <div class="col-sm-7 controls">
                <select onchange="ev_get_list_matiere_by_classe(this)" placeholder="<?php echo $this->lang->line("classe"); ?>" name="clas" id="clas" class="validate[required] width-100">
                    <option></option>
                   <?php $rsclasse->getSelectOption("description", (isset($clas)) ? $clas :NULL,"idNiveau"); ?>
                </select>
            </div>
        </div>
         <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("matiere"); ?></label>
            <div class="col-sm-7 controls">
                 <select placeholder="<?php echo $this->lang->line("matiere"); ?>" name="matiere" id="matiere" class="validate[required] width-100">
                     <option></option>
                    <option value=""><?php echo $this->lang->line('none'); ?></option>
                   <?php $rsMatiere->getSelectOption("description", (isset($codemat)) ? $codemat :NULL); ?>
                 </select>
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    
    var ajax_file_data = null;

    
    
    jQuery(document).ready(function ($) {
        $("#clas, #matiere").select2({allowClear:true});
        clear_select2error();
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
    });
    
    function conf_add_new_file(){
        confirmbox("ajax_add_new_file()");
    }
    
    function ajax_add_new_file(){
         var avatarForm = $("#_avatar_form");
            ajax_data = new FormData(avatarForm[0]);
         try {
                if (!!window.FormData) {
                    wait();
                    $.ajax({
                        url: "<?php echo base_url(); ?>resultatscholaire/evaluation_upload_file",
                        type: "post",
                        async: false,
                        data: ajax_data,
                        processData: false,
                        contentType: false,
                        success: function (data) {
                            unwait();
                            result = isjson(data);
                            if (result) {
                                $("#del_link_file").attr("data-target", result.filename);
                                $("#del_link_file").attr("class","btn btn-danger");
                                $("#del_link_file").attr("onclick","conf_delete_linked_file(this)");
                                $("#del_link_file").text("<?php echo $this->lang->line('deletelinkfile'); ?>");
                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                ajaxview('<?php echo base_url(); ?>resultatscholaire/evaluation');
                            }
                        }
                    });
                } else {
                    notify("Votre navigateur n'est pas adapter a ce genre d'operation !!!", null, "warning");
                }
            } catch (err) {
                notify("Le serveur a du mal à traiter votre demande (" + err + "). Si ce probleme persiste reporter nous votre souci ou consulter votre administrateur pour plus d'information. ", null, "warning");
            }
    }
    
    function select_file(){
        $("#__avatarInput").trigger("click");
    }
    
    function conf_delete_linked_file() {
        confirmbox("delete_linked_file()");
    }
    
    function delete_linked_file(){
        
        try {
            $("#del_link_file").button("loading");
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>resultatscholaire/delete_evaluation_file",
                type: "post",
                data: {
                    target_doc: $("#del_link_file").attr("data-target"),
                    target_code: $("#frm_record").attr("data-target")
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    $("#del_link_file").button("reset");
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            $("#del_link_file").attr("class","btn btn-primary");
                            $("#del_link_file").attr("onclick","select_file(this)");
                            $("#del_link_file").text("<?php echo $this->lang->line('addfile'); ?>");
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>resultatscholaire/evaluation');
                        } else {
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            notify("<?php echo $this->lang->line('jsfailend'); ?> : " + err, null, "error");
            $("#del_link_file").button("reset");
        }
    }
    
          
    function confUpdateRecord() {
        if ($("#frm_record").validationEngine("validate")) {
            confirmbox("updateRecord()");
        }
    }
    
    
    function updateRecord() {
        wait();
        $.ajax({
            type: "POST",
            data: {
                target_code: "<?php echo (isset($target)) ? $target : ""; ?>",
                code: $("#codeevaluation").val(),
                dateComposition: $("#datecomposition").val(),
                mat: $("#matiere").val(),
                cla: $("#clas").val()
            },
            url: "<?php echo base_url() . "resultatscholaire/update_evaluation"; ?>",
            success: function (data) {
                result = isjson(data);
                unwait();
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            closepopupform();
                            ajaxview('<?php echo base_url(); ?>resultatscholaire/evaluation');
                            
                            break;
                        case "fail-duplicate":
                            notify("<?php echo $this->lang->line('jserrdupplicatecode'); ?>", null, "warning");
                            break;
                        default :
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                            break;
                    }
                } else {
                   notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                }
            }
        });
    }
    
    function ajax_validate_code() {
         var re = "";
         wait();
        $.ajax({
            type: "POST",
            async: false,
            data: {
                value: $("#codeevaluation").val(),
                target_code : "<?php echo (isset($target)) ? $target : ""; ?>"
            },
            url: "<?php echo base_url() . 'resultatscholaire/validate_evaluation_code'; ?>",
            success: function (data) {
                result = isjson(data);
                unwai();
                if (result) {
                    re = $.trim(result.status);
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }
            }
        });
        return re;
    }
    
    function validate_code() {
        if ( ajax_validate_code() == "exist") {
            return "<?php echo $this->lang->line('jserrdupplicatecode'); ?>";
        }
    }
    
    function ev_get_list_matiere_by_classe(me) {
                $('#matiere').empty().select2("val","");
                wait();
                $.ajax({
                    type: "POST",
                    data: {
                        classe: $("#clas").val(),
                        niveau: $("#clas option:selected").attr("data-idNiveau")
                    },
                    url: "<?php echo base_url() ?>resultatscholaire/get_list_matiere_by_classe",
                    success: function (data) {
                        result = isjson(data);
                        unwait();
                        if (result) {
                            var n = result.records.length;
                            var i = 0;
                            var opt = '<option value=""></option>';
                            for (i = 0; i < n; i++) {
                                opt = opt + '<option  value="' + result.records[i].id + '">' + result.records[i].description + '</option>';
                            }
                            $('#matiere').append(opt);
                        }
                    }
                });
            }
            
   


</script>