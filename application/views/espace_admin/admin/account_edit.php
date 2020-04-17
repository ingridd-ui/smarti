<?php
if ($rs) {
    $user = $rs[0];
    ?> 

    <div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
        <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-user"></i> 
                </span><?php echo $this->lang->line('useraccount'); ?></h3>
        </div>
        <div style="padding: 0; box-shadow: 0; " class="panel-body">
            <div class="row">
                <div class="col-md-8">
                    <form data-usercode ="<?php echo $user->id; ?>" name="frm_user_account" id="frm_user_account" role="form" action="#" class="form-horizontal">
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('nompren'); ?></label>
                            <div class="col-sm-7 controls">
                                <input class="validate[required, maxSize[60]]" type="text" value="<?php echo $user->nomPren; ?>" id="user_nomprenom" name="user_nomprenom" placeholder="<?php echo $this->lang->line('nompren'); ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('email'); ?></label>
                            <div class="col-sm-7 controls">
                                <input  class="validate[required, custom[email], funcCall[checkEmail] maxSize[60]]" value="<?php echo $user->email; ?>" id="user_email" name="user_email" type="text" placeholder="example@yahoo.com">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('phoneno'); ?></label>
                            <div class="col-sm-7 controls">
                                <input class="validate[required, maxSize[16]]" type="text" value="<?php echo $user->contact; ?>" id="user_contact" name="user_contact" placeholder="(+226) xx xx xxx">
                            </div>
                        </div>
                    </form>


                </div>
                    <div  class="col-md-3">

                        <div class="form-group">
                            <div class="checkbox">
                                <label>
                                    <input onchange="fctResetPwd(this)" id="checkresetPwd" name="checkresetPwd" type="checkbox"><?php echo $this->lang->line('resetpwd'); ?>
                                </label>
                            </div>
                            <div id="divResetPwd" style="display: none;" class="input-group">
                                <input id="resetPwd" name="resetPwd" placeholder="<?php echo $this->lang->line('newpwd'); ?>" type="text" class="form-control validate[required, minSize[5], maxSize[10]]">
                                <span class="input-group-btn">
                                    <button onclick="confsavePwdReset()" class="btn btn-primary" type="button"> <i class="fa fa-check"></i> </button>
                                </span>
                            </div><!-- /input-group -->
                        </div>
                    </div>
                </div>
            </div>
        </div>

<script type="text/javascript">
        $(document).ready(function () {
            $("#usergroup").select2();
            clear_select2error();
        });
        
        function validateEmail(field){
            var re="";
             $.ajax({
                type: "POST",
                async:false,
                data: {
                    email: field.val(),
                    code : $("#frm_user_account").attr("data-usercode")
                },
                url: "<?php echo base_url() . "administration/verifyEmailExist"; ?>",
                success: function (data) {
                    result = isjson(data);
                    if (result) {
                        if(result.status == "exist"){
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
        
        function checkEmail(field, rule, i, option){
           var re = validateEmail(field);
           if (re=="exist") {
                return "<?php echo $this->lang->line('jsemailexisterror'); ?>";
           }
        }
        
        function confsavePwdReset(){
           if ($("#resetPwd").validationEngine("validate")) {
              confirmbox("savePwdReset()");
           } 
        }
        
        function savePwdReset(){
            $("#divResetPwd").attr("style","display:none");
            $("#checkresetPwd").prop("checked",false);
            $.ajax({
                type: "POST",
                data: {
                    user_code: $("#frm_user_account").attr("data-usercode"),
                    pwd:  $("#resetPwd").val()
                },
                url: "<?php echo base_url() . "administration/resetUserPwd"; ?>",
                success: function (data) {
                    result = isjson(data);
                    if (result && result.status == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>",null, "success");
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        }
        
        function fctResetPwd(me){
            if($(me).is(":checked")){
                notify("<?php echo $this->lang->line('jsclicktosave'); ?>");
                $("#divResetPwd").attr("style","display:block");
            }else{
                $("#divResetPwd").attr("style","display:none");
            }
        }
        
        function confupdateData(){
           if ($("#frm_user_account").validationEngine("validate")) {
              confirmbox("updateData()");
           } 
        }
        
        function updateData(){
            wait();
            $.ajax({
                type: "POST",
                data: {
                    user_code: $("#frm_user_account").attr("data-usercode"),
                    nomPren:  $("#user_nomprenom").val(),
                    email:  $("#user_email").val(),
                    contact:  $("#user_contact").val(),
                    idGroup:  $("#usergroup").val()
                },
                url: "<?php echo base_url() . "administration/updateUserInfos"; ?>",
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result && result.status == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>",null, "success");
                        ajaxview('<?php echo base_url(); ?>administration/userAccount');
                        closepopupform();
                      
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        }
        



        </script>

    <?php
} else {
    ?>
    <div>
        no data
    </div>

<?php } ?>
