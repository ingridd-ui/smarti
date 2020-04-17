<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>messagerie')"><span class="fa fa-home"></span> <?php echo $this->lang->line('MESSAGERIE'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('config'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div class="vd_content-section clearfix"> <!-- Main content start -->
    <h1 class="page-title">
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('config'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-envelope-o"></i> 
                </span><?php echo $this->lang->line('message'); ?>
            </h3>
            <div class="vd_panel-menu">
                <div class=" menu entypo-icon smaller-font">
                    <div data-action="click-trigger"  class="menu-trigger"> <i class="fa fa-gear"></i> </div>
                    <div class="vd_mega-menu-content  width-xs-2  left-xs" data-action="click-target" style="display: none;">
                        <div class="child-menu">
                            <div class="content-list content-menu">
                                <ul class="list-wrapper pd-lr-10">
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="menu entypo-icon"> <i class="fa fa-minus"></i> </div>
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>messagerie/configuration')" > <i class="fa fa-refresh"></i> </div>
            </div>
        </div>

        <ul class="nav nav-tabs">
            <li class="active"><a data-toggle="tab" href="#tab_conf_email"><i class="fa fa-send"></i> <?php echo $this->lang->line('email'); ?></a></li>
            <li class=""><a data-toggle="tab" href="#tab_conf_sms"><i class="fa fa-archive"></i> SMS</a></li>
            <li class=""><a data-toggle="tab" href="#tab_conf_infobip"><i class="fa fa-archive"></i> INFOBIP</a></li>
            <li class=""><a data-toggle="tab" href="#tab_conf_cm"><i class="fa fa-archive"></i> CM</a></li>
        </ul>              
        <div class="tab-content mgbt-xs-20">
            <div style="padding-top:10px;" id="tab_conf_email" class="tab-pane active">
                <form action="#" role="form" class="form-horizontal">
                    <div class="row">
                        <div class="col-sm-7">
                            <div class="form-group">
                                <label class="col-sm-4 control-label"><?php echo $this->lang->line("cc"); ?></label>
                                <div class="col-sm-7 controls">
                                    <input  type="text" id="msg_send_cc" value="<?php echo $cc; ?>" name="msg_send_cc" placeholder="<?php echo $this->lang->line("cc"); ?>">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-4 control-label"><?php echo $this->lang->line("from"); ?></label>
                                <div class="col-sm-7 controls">
                                    <input value="<?php echo $from; ?>" type="text" id="msg_send_from" name="msg_send_from" placeholder="<?php echo $this->lang->line("from"); ?>">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-4 control-label"></label>
                                <div class="col-sm-7 controls">
                                    <button onclick="conf_save_email_setting(this)" class="btn btn-primary" type="button"><i class="fa fa-save"></i>  <?php echo $this->lang->line("save"); ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div id="tab_conf_sms" class="tab-pane">
                <form action="#" role="form" class="form-horizontal">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label class="col-sm-2 control-label"><?php echo $this->lang->line("telindicateur"); ?></label>
                                <div class="col-sm-9 controls">
                                    <input type="text" id="sms_msg_telindicateur" value="<?php echo $sms_telindicateur; ?>" name="infobip_msg_telindicateur" placeholder="<?php echo $this->lang->line("telindicateur"); ?>">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label"><?php echo $this->lang->line("from"); ?></label>
                                <div class="col-sm-9 controls">
                                    <input  type="text" value="<?php echo $sms_from; ?>" id="sms_msg_send_from" name="sms_msg_send_from" placeholder="<?php echo $this->lang->line("from"); ?>">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label"><?php echo $this->lang->line("fsrsmspardefaut"); ?></label>
                                <div class="col-sm-9 controls">
                                    <select id="sms_gateway" class="with-100">
                                        <option></option>
                                        <option <?php echo ($sms_gateway =='infobip') ? 'selected':'' ?> value="infobip">INFOBIP</option>
                                        <option <?php echo ($sms_gateway =='cm') ? 'selected':'' ?> value="cm">CM</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label"></label>
                                <div class="col-sm-9 controls">
                                    <button onclick="conf_save_sms_setting(this)" class="btn btn-primary" type="button"><i class="fa fa-save"></i>  <?php echo $this->lang->line("save"); ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div id="tab_conf_infobip" class="tab-pane">
                <form action="#" role="form" class="form-horizontal">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label class="col-sm-2 control-label"><?php echo $this->lang->line("fsrsms"); ?></label>
                                <div class="col-sm-9 controls">
                                    <input readonly type="text" value="INFOBIP"   placeholder="">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label"><?php echo $this->lang->line("gateurl"); ?></label>
                                <div class="col-sm-9 controls">
                                    <input type="text" id="infobip_url" value="<?php echo $infobip_url; ?>" placeholder="<?php echo $this->lang->line("gateurl"); ?>">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label"><?php echo $this->lang->line("username"); ?></label>
                                <div class="col-sm-9 controls">
                                    <input type="text" value="<?php echo $infobip_username; ?>" id="infobip_username" name="username" placeholder="<?php echo $this->lang->line("username"); ?>">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label"><?php echo $this->lang->line("mdp"); ?></label>
                                <div class="col-sm-9 controls">
                                    <input type="password" value="<?php echo $infobip_mdp; ?>" id="infobip_mdp" name="mdp" placeholder="<?php echo $this->lang->line("mdp"); ?>">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label"><?php echo $this->lang->line("gatekey"); ?></label>
                                <div class="col-sm-9 controls">
                                    <input disabled type="text" value="<?php echo $infobip_authentification; ?>" id="infobip_authentification" name="gatekey" placeholder="<?php echo $this->lang->line("gatekey"); ?>">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="col-sm-2 control-label"></label>
                                <div class="col-sm-9 controls">
                                    <button onclick="conf_save_infobip_setting(this)" class="btn btn-primary" type="button"><i class="fa fa-save"></i>  <?php echo $this->lang->line("save"); ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div id="tab_conf_cm" class="tab-pane">
                <form action="#" role="form" class="form-horizontal">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label class="col-sm-2 control-label"><?php echo $this->lang->line("fsrsms"); ?></label>
                                <div class="col-sm-9 controls">
                                    <input readonly type="text" value="CM" placeholder="">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label"><?php echo $this->lang->line("gateurl"); ?></label>
                                <div class="col-sm-9 controls">
                                    <input type="text" id="cm_url" value="<?php echo $cm_url; ?>" placeholder="<?php echo $this->lang->line("gateurl"); ?>">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label"><?php echo $this->lang->line("gatekey"); ?></label>
                                <div class="col-sm-9 controls">
                                    <input type="text" value="<?php echo $cm_authentification; ?>" id="cm_authentification" name="gatekey" placeholder="<?php echo $this->lang->line("gatekey"); ?>">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="col-sm-2 control-label"></label>
                                <div class="col-sm-9 controls">
                                    <button onclick="conf_save_cm_setting(this)" class="btn btn-primary" type="button"><i class="fa fa-save"></i>  <?php echo $this->lang->line("save"); ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .tab-content{
        padding-top: 10px;
    }
</style>
<script type="text/javascript">
    
    function conf_save_email_setting() {
        confirmbox('save_email_setting()');
    }

    function save_email_setting(me) {
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>messagerie/save_email_setting",
                data: {
                    cc: $("#msg_send_cc").val(),
                    from: $("#msg_send_from").val()
                },
                success: function (data) {
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                       
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");

                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            notify("Code err : " + err, null, "error");
        }
    }
    
    function conf_save_sms_setting() {
        confirmbox('save_sms_setting()');
    }
    
    function save_sms_setting(me) {
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>messagerie/save_sms_setting",
                data: {
                    from: $("#sms_msg_send_from").val(),
                    indicator: $("#sms_msg_telindicateur").val(),
                    gateway: $("#sms_gateway").val()
                },
                success: function (data) {
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                       
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");

                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            notify("Code err : " + err, null, "error");
        }
    }
    
    function conf_save_infobip_setting() {
        confirmbox('save_infobip_setting()');
    }
    
    function save_infobip_setting(me) {
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>messagerie/save_infobip_setting",
                data: {
                    url: $("#infobip_url").val(),
                    username: $("#infobip_username").val(),
                    mdp: $("#infobip_mdp").val(),
                    authentification: $("#infobip_authentification").val()
                },
                success: function (data) {
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                       
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");

                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            notify("Code err : " + err, null, "error");
        }
    }
    
    function conf_save_cm_setting() {
        confirmbox('save_cm_setting()');
    }
    
    function save_cm_setting(me) {
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>messagerie/save_cm_setting",
                data: {
                    url: $("#cm_url").val(),
                    authentification: $("#cm_authentification").val()
                },
                success: function (data) {
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                       
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");

                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            notify("Code err : " + err, null, "error");
        }
    }
    
    
</script>
