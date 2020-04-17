    <div class="panel widget">
        <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('shiftingdb'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>administration/database')"> <i class="fa fa-refresh"></i> </div>
                <div  class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
                <div  class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        
        <div style="padding: 0; box-shadow: 0; " class="panel-body">
            <div class="row">
                <div class="col-md-12">
                    <form name="frm_user_account" id="frm_user_account" role="form" action="#" class="form-horizontal">
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('currentdb'); ?></label>
                            <div class="col-sm-7 controls">
                                <input class="" type="text" disabled value="<?php echo $currentdb; ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('selecteddb'); ?></label>
                            <div class="col-sm-7 controls">
                                <input  class="" id="selecteddb" disabled name="selecteddb" value="<?php echo $selecteddb; ?>" type="text" placeholder="">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('usernameseleddb'); ?></label>
                            <div class="col-sm-7 controls">
                                <input  class="" id="usernameseleddb" name="usernameseleddb" type="text" placeholder="<?php echo $this->lang->line('usernameseleddb'); ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('passwordselecteddb'); ?></label>
                            <div class="col-sm-7 controls">
                                <input  class="" id="passwordselecteddb" name="passwordselecteddb"  type="password" placeholder="<?php echo $this->lang->line('passwordselecteddb'); ?>">
                            </div>
                        </div>
                    </form>
                </div>
                </div>
            </div>

    </div>
    <div class="panel-footer ar">
        <button onclick="conf_shift_db()" class="btn btn-sm btn-primary"> <i class="fa fa-check"></i> <?php echo $this->lang->line('valider'); ?></button>
    </div>

<script type="text/javascript">
    jQuery(document).ready(function ($) {

    });
    
    function editUsergroup(me) {
        var code = $(me).attr("data-code");
        var desc = $(me).attr("data-desc");

        $("#list_group").attr("currentEdit", $(me).attr("id"));
        ajaxpopupform("<?php echo base_url(); ?>administration/editGroup", false, false, "lg", "idGroup=" + code + "&description=" + desc + "")

    }

    function delusergroup(me) {

        confirmbox("confDeleteUserGroup('" + $(me).attr("id") + "')", "<?php echo $this->lang->line('jsconfdeletemsg'); ?>");
    }

    function confDeleteUserGroup(meID) {
        var code = $("#" + meID).attr("data-code");

        try {
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>administration/deleteUserGroup",
                data: {
                    code: code
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result && result.status == "success") {
                        var oTable = $("#list_group").DataTable();
                        oTable.row($("#" + meID).parent().parent())
                                .remove()
                                .draw();

                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            unwait();
        }

    }


    function modifyGrouptState(me) {
        var newstate = $(me).bootstrapSwitch("state");


        confirmbox("updateUserGroupState(" + newstate + ",'" + $(me).attr("id") + "')", "<?php echo $this->lang->line('jsconfUpdateRightmsg'); ?>");


        $(me).bootstrapSwitch("destroy");
        if (newstate) {
            $(me).removeAttr("checked");
        } else {
            $(me).prop("checked", "checked");
        }
        $(me).bootstrapSwitch();

    }

    function updateUserGroupState(state, meID) {
        var code = $("#" + meID).attr("data-code");

        try {
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>administration/updateUserGroupState",
                data: {
                    state: state,
                    code: code
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result && result.status == "success") {
                        var newstate = !$("#" + meID).bootstrapSwitch("state");
                        $("#" + meID).bootstrapSwitch("destroy");

                        if (newstate) {
                            $("#" + meID).prop("checked", "checked");
                        } else {
                            $("#" + meID).removeAttr("checked");
                        }

                        $("#" + meID).bootstrapSwitch();
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            unwait();
        }
    }


    function conf_shift_db() {
        try {
            wait();
            var username = $("#usernameseleddb").val(),
                  pwd = $("#passwordselecteddb").val(),
                  dbname = $("#selecteddb").val();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>administration/database_verify_user",
                data: {
                    dbname: dbname,
                    username: username,
                    pwd: pwd
                },
                success: function (data) {
                    var result = isjson(data);
                    unwait();
                    if (result && result.status == "success") {
                        confirmbox('accept_shifting("'+dbname+ '")');
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            unwait();
        }
    }
    
    function accept_shifting(db) {
        try {
            wait();
            var dbname = $("#selecteddb").val();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>administration/database_shift_db",
                data: {
                    dbname: dbname
                },
                success: function (data) {
                    var result = isjson(data);
                    unwait();
                    if (result && result.status == "success") {
                        window.location = "<?php echo base_url() ?>user/logout";
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            unwait();
        }
    }


</script>

