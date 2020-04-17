<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-user"></i> 
            </span><?php echo $this->lang->line('title_change_pwd'); ?></h3>
    </div>

    <form id="frm_user_pwd" role="form" action="#" class="form-horizontal">
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("oldpwd"); ?></label>
            <div class="col-sm-7 controls">
                <input class="validate[required, maxSize[10]]" type="password" id="user_oldpwd" name="user_oldpwd" placeholder="<?php echo $this->lang->line("oldpwd"); ?>">
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("newpwd"); ?></label>
            <div class="col-sm-7 controls">
                <input class="validate[required, minSize[5], maxSize[10]]" id="user_newpwd" name="user_newpwd" type="password" placeholder="<?php echo $this->lang->line("newpwd"); ?>">
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line('confpwd'); ?></label>
            <div class="col-sm-7 controls">
                <input class="validate[required, equals[user_newpwd]]" type="password"  id="user_confirm" name="user_confirm" placeholder="<?php echo $this->lang->line("confirmpwd"); ?>">
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    function updatepwd() {
        if ($("#frm_user_pwd").validationEngine("validate")) {
            $.ajax({
                type: "POST",
                data: {
                    oldpwd: $("#user_oldpwd").val(),
                    newpwd: $("#user_newpwd").val()
                },
                url: "<?php echo base_url() . "user/update_userpwd/true"; ?>",
                success: function (data) {
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                         notify ("<?php echo $this->lang->line('jssuccessend'); ?>", "Ooops", "success"); 
                        closepopupform();

                    } else {
                        notify ('<?php echo $this->lang->line('msg_oldpwd_incorrect'); ?>', "Oops!!!", "error"); 
                    }
                }
            });
        }
    }
</script>