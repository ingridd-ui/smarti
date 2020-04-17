<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <form  name="frm_user_account" id="frm_user_account" role="form" action="#" class="form-horizontal">
        <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-user"></i> 
                </span><?php echo $this->lang->line('useraccount'); ?></h3>
        </div>
        <div style="padding: 0; box-shadow: 0; " class="panel-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="col-sm-4 control-label"><?php echo $this->lang->line('nompren'); ?></label>
                        <div class="col-sm-7 controls">
                            <input class="validate[required, maxSize[60]]" type="text"  id="user_nomprenom" name="user_nomprenom" placeholder="<?php echo $this->lang->line('nompren'); ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label"><?php echo $this->lang->line('login'); ?></label>
                        <div class="col-sm-7 controls">
                            <input class="validate[required, funcCall[checkEmail], maxSize[60]]"  id="user_email" name="user_email" type="text" placeholder="example@yahoo.com">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label"><?php echo $this->lang->line('phoneno'); ?></label>
                        <div class="col-sm-7 controls">
                            <input class="validate[required, maxSize[16]]" type="text"  id="user_contact" name="user_contact" placeholder="(+226) xx xx xxx">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label"><?php echo $this->lang->line('defaulpwd'); ?></label>
                        <div class="col-sm-7 controls">
                            <input class="validate[required, maxSize[10]]" type="text"  id="defaulpwd" name="defaulpwd" placeholder="<?php echo $this->lang->line('defaulpwd'); ?>">
                        </div>
                    </div>
                </div>
                <div  class="col-md-6">
                    <div class="form-group">
                        <label class="col-md-4 control-label"><?php echo $this->lang->line('instpardefaut'); ?></label>
                        <div class="col-md-7 controls">
                            <select onchange="ncclear_etudiant()" id="instpardefaut" name="instpardefaut" placeholder="<?php echo $this->lang->line("instpardefaut"); ?>" class="validate[required] width-100">
                                <option></option>
                                <?php $rsInstitution->getSelectOption("nom"); ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label"><?php echo $this->lang->line('usergroup'); ?></label>
                        <div class="col-md-7 controls">
                            <select onchange="ncclear_etudiant()" id="usergroup" name="usergroup" placeholder="<?php echo $this->lang->line("niveau"); ?>" class="validate[required] width-100">
                                <option></option>
                                <?php $rsGroup->getSelectOption("description"); ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label"><?php echo $this->lang->line('statut'); ?></label>
                        <div class="col-md-7 controls">
                            <input data-on-text="<?php echo $this->lang->line('on'); ?>"  
                               data-off-text=" <?php echo $this->lang->line('off'); ?>" 
                               name="switcher" type="checkbox" 
                               data-wrapper-class="success"
                               data-size="mini" data-rel="switch"
                               id="user_actif"
                               />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script type="text/javascript">
    $(document).ready(function () {
        $('#frm_user_account select').select2();
        clear_select2error();
        $("[name='switcher']").bootstrapSwitch();
    });

    function validateEmail(field) {
        var re = "";
        $.ajax({
            type: "POST",
            async: false,
            data: {
                email: field.val()
            },
            url: "<?php echo base_url() . "administration/verifyEmailExist"; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    if ($.trim(result.status) == "exist") {
                        re = result.status;
                    }
                } else {
                    field.val("");
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }
            }
        });
        return re;
    }

    function checkEmail(field, rule, i, option) {
        var re = validateEmail(field);
        if (re == "exist") {
            return "<?php echo $this->lang->line('jsemailexisterror'); ?>";
        }
    }


    function confsaveData() {
        if ($("#frm_user_account").validationEngine("validate")) {
            confirmbox("saveData()");
        }
    }

    function saveData() {

        wait("body");
        $.ajax({
            type: "POST",
            data: {
                nomPren: $("#user_nomprenom").val(),
                email: $("#user_email").val(),
                contact: $("#user_contact").val(),
                isActif: $("#user_actif").bootstrapSwitch("state"),
                pwd: $("#defaulpwd").val(),
                institut: $("#instpardefaut").val(),
                groupUtilisateur: $("#usergroup").val(),
            },
            url: "<?php echo base_url() . "administration/saveNewUser"; ?>",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result && $.trim(result.status) == "success") {
                    notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    ajaxview('<?php echo base_url(); ?>administration/userAccount');
                    closepopupform();
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }
            }
        });
    }




</script>

