<?php
if ($userRs) {
    $user = $userRs[0];
    ?> 

    <div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
        <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-user"></i> 
                </span><?php echo $this->lang->line('title'); ?></h3>
        </div>
        <div style="padding: 0; box-shadow: 0; " class="panel-body">
            <div class="row">
                <div class="col-md-8">
                    <form id="frm_user_profile" role="form" action="#" class="form-horizontal">
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('nomprenom'); ?></label>
                            <div class="col-sm-7 controls">
                                <input class="validate[required, maxSize[60]]" type="text" value="<?php echo $user->nomPren; ?>" id="user_nomprenom" name="user_nomprenom" placeholder="<?php echo $this->lang->line('nomprenom'); ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('login'); ?></label>
                            <div class="col-sm-7 controls">
                                <input class="validate[required, maxSize[60]]" value="<?php echo $user->email; ?>" id="user_email" name="user_email" type="text" placeholder="example@yahoo.com">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('contact'); ?></label>
                            <div class="col-sm-7 controls">
                                <input class="validate[required, maxSize[16]]" type="text" value="<?php echo $user->contact; ?>" id="user_contact" name="user_contact" placeholder="(+226) xx xx xxx">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('usergroup'); ?></label>
                            <div class="col-sm-7 controls">
                                <input disabled value="<?php echo element('groupName', $this->session->userdata('logdata')); ?>"id="user_group" name="user_group" type="text" placeholder="<?php echo $this->lang->line('usergroup'); ?>">
                            </div>
                        </div>
                    </form>


                </div>
                <div  class="col-md-3">
                    <a href="javascript:" onclick="editPicture()" >
                        <div id="user_imgpreviewcontenair" data-imgFolder = "<?php echo (isset($imgFolder)) ? md5($imgFolder) : ''; ?>" style="width: 184px; height: 184px; margin: 0; overflow: hidden;" class="thumbnail">

                            <img width="180px" height="180px"  alt="image !!!" src="<?php echo base_url() . 'dbfiles/user_profile/' . $this->session->userdata("user_profile_pic"); ?>" />

                        </div>
                    </a>
                    <button onclick="<?php echo ($this->session->userdata("user_profile_pic") == 'sys_default.png') ? 'editPicture()' : 'conf_del_profile()' ?>" style="width: 184px;" class="btn-link" href="#"> <i class="fa fa-file-image-o"></i> <?php echo ($this->session->userdata("user_profile_pic") == 'sys_default.png') ? $this->lang->line('selectpic') : $this->lang->line('deletepic'); ?></button><br>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">

                        function conf_del_profile() {
                            confirmbox("delete_profile()");
                        }


                        function profile_update_profile() {
                            try {
                                if ($("#_avatar-setting").attr("data-src-folder") !== "-1") {
                                    try {
                                        if (!!window.FormData) {
                                            var avatarForm = $("#_avatar_form");
                                            $.ajax({
                                                url: '<?php echo base_url() ?>user/profile_picture_update',
                                                type: "post",
                                                data: new FormData(avatarForm[0]),
                                                processData: false,
                                                contentType: false,
                                                success: function (data) {
                                                    result = isjson(data);
                                                    if (result && result.status == "success") {
                                                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                                        $('#top-menu-profile img').attr('src', '<?php echo base_url() ?>dbfiles/user_profile/' + result.fname);
                                                        closepopupform();
                                                    } else {
                                                        notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                                                    }
                                                }
                                            });
                                        } else {
                                            notify(lang.msg_browser_not_support, null, "warning");
                                        }
                                    } catch (err) {
                                        notify(lang.msg_internal_servor_error + " : " + err, null, "warning");
                                    }

                                }
                            } catch (err) {

                            }
                        }

                        function delete_profile() {
                            $.ajax({
                                type: "POST",
                                url: "<?php echo base_url() . "user/delete_profile"; ?>",
                                success: function (data) {
                                    result = isjson(data);
                                    if (result && result.status == "success") {
                                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                        $("#user_imgpreviewcontenair img, #top-menu-profile img").attr("src", "<?php echo base_url() . 'dbfiles/user_profile/sys_default.png'; ?>")
                                    } else {
                                        notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                                    }
                                }
                            });


                        }
                        function conf_update_profile() {
                            if ($("#frm_user_profile").validationEngine("validate")) {
                                confirmbox("updateProfile()");
                            }
                        }

                        function editPicture() {
                            $.ajax({
                                type: "POST",
                                url: '<?php echo base_url() ?>user/profile_imgresizer/true',
                                success: function (data) {
                                    unwait();
                                    result = isjson(data);
                                    if (result) {
                                        $("#_popup_body").empty();
                                        popup_header_footer(false, result.footer)
                                        $("#_popup_body").fadeOut().append(result.view).fadeIn();
                                    } else {
                                        notify(lang.msg_internal_servor_error, null, "warning");
                                    }
                                }
                            });
                        }

                        function updateProfile() {
                            $.ajax({
                                type: "POST",
                                data: {
                                    nomPren: $("#user_nomprenom").val(),
                                    email: $("#user_email").val(),
                                    contact: $("#user_contact").val()
                                },
                                url: "<?php echo base_url() . "user//update_userprofile/true"; ?>",
                                success: function (data) {
                                    result = isjson(data);
                                    if (result && $.trim(result.status) == "success") {
                                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                        closepopupform();

                                    } else {
                                        notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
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
