<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>messagerie')"><span class="fa fa-home"></span> <?php echo $this->lang->line('MESSAGERIE'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('sms'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('newmessage'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-envelope-o"></i> 
                </span><?php echo $this->lang->line('sms'); ?></h3>
            <div class="vd_panel-menu">
                <div class=" menu entypo-icon smaller-font">
                    <div data-action="click-trigger"  class="menu-trigger"> <i class="fa fa-gear"></i> </div>
                    <div class="vd_mega-menu-content  width-xs-2  left-xs" data-action="click-target" style="display: none;">
                        <div class="child-menu">
                            <div class="content-list content-menu">
                                <ul class="list-wrapper pd-lr-10">
                                    <li> <a href="javascript:" onclick="mydoc_new_folder_form(this)"> <div class="menu-icon"></i><i class=" fa fa-folder"></i></div> <div class="menu-text"><?php echo $this->lang->line('newfolder'); ?></div> </a> </li>
                                    <li> <a href="javascript:" onclick="mydoc_import_file(this)"> <div class="menu-icon"><i class=" fa fa-upload"></i></div> <div class="menu-text"><?php echo $this->lang->line('importfile'); ?></div> </a> </li>
                                    <li class="line"></li>
                                    <li> <a href="javascript:" onclick="confirm_open_folder(this);"> <div class="menu-icon"><i class="fa fa-refresh"></i></div> <div class="menu-text"><?php echo $this->lang->line('refresh'); ?></div> </a> </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="menu entypo-icon"> <i class="fa fa-minus"></i> </div>
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>messagerie/sms_new')" > <i class="fa fa-refresh"></i> </div> 
            </div>
        </div>
        <div class="tab-content mgbt-xs-20">
            <div id="tab_new_message" class="tab-pane active">
                <form style="padding: 5px;" id="frm_new_msg_email" action="#" role="form" class="form-horizontal">
                    <div class="row">
                        <div class="col-md-7">

                            <div class="form-group clearfix">
                                <label class="col-md-4 control-label"><?php echo $this->lang->line('fsrsms'); ?></label>
                                <div class="col-md-8 controls">
                                    <input type="text" placeholder="<?php echo $this->lang->line('fsrsms'); ?>" value="<?php echo $sms_gateway_provider ?>" readonly class="input-border-btm">
                                </div>
                            </div>
                            <div class="form-group  clearfix">
                                <label class="col-md-4 control-label"><?php echo $this->lang->line('from'); ?></label>
                                <div class="col-md-8 controls">
                                    <input type="text" readonly value="<?php echo $sms_from; ?>" placeholder="<?php echo $this->lang->line('from'); ?>" class="input-border-btm">
                                </div>
                            </div>
                            <div class="form-group clearfix">
                                <label class="col-md-4 control-label"><a onclick="sms_show_sento_form(this)" href="javascript:"><i class="fa fa-magic"></i>  <?php echo $this->lang->line('to'); ?></a></label>
                                <div class="col-md-8 controls">
                                    <input type="text" onchange="get_validate_phone_no_list()" placeholder="<?php echo $this->lang->line('telexple'); ?>" class="input-border-btm" id="sms_msg_send_to">
                                </div>
                            </div>
                            <hr/>
                            <div class="form-group">
                                <div class="col-sm-12 controls">
                                    <textarea maxlength="160"  id="new_sms_message_content" style="height: 150px;" class="width-100" placeholder="<?php echo $this->lang->line('messagecontent'); ?>"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <textarea id="sms_remarque" placeholder="<?php echo $this->lang->line('remarque'); ?>" style="height: 320px;"></textarea>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>          
    <div class="panel-footer">
        <button class="btn vd_btn vd_bg-green vd_white" onclick="cont_send_new_msg_sms(1)" type="button"><i class="fa fa-envelope append-icon"></i> <?php echo $this->lang->line('send'); ?></button>
        <button class="btn vd_btn vd_bg-yellow vd_white"  onclick="cont_send_new_msg_sms(0)" type="button"><i class="fa fa-archive append-icon"></i> <?php echo $this->lang->line('savetodraft'); ?></button>
    </div>
</div> <!-- Main content end -->
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        $('#sms_contact_source').select2()
    });

    skipreadyfunction = true;

    function sms_show_sento_form(me) {
        ajaxpopupform("<?php echo base_url(); ?>messagerie/get_sms_sento_form")
    }

    function format_phone_no__(no) {
        var indi = "<?php echo $sms_telindicateur; ?>";
        var n = indi.length;
        no = no.replace(/\D+/g, '');
        
        ind = no.substr(0, n);
        if (indi !== ind) {
            no = indi + no;
        }
        if(no.length <= n){
            no = '';
        }
        return no;
    }

    function get_validate_phone_no_list() {
        var list_sms = $("#sms_msg_send_to").val();
        if ($.trim(list_sms) !== "") {
            indi = "<?php echo $sms_telindicateur; ?>";
            var ar = list_sms.split(',');
            var valid_phone_no = '';
            if (ar.length > 0) {
                for (i = 0; i < ar.length; i++) {
                    if(format_phone_no__(ar[i]) !==''){
                        valid_phone_no += format_phone_no__(ar[i]) + ', ';
                    }
                }
                $("#sms_msg_send_to").val(rtrim(valid_phone_no, ','));
                return rtrim(valid_phone_no, ',');
            } else {
                $("#sms_msg_send_to").val('');
                return '';
            }
        } else {
            return '';
        }
    }

    function cont_send_new_msg_sms(opt) {
        if (get_validate_phone_no_list() !== '' && $('#new_sms_message_content').val() !== '') {
            confirmbox('send_new_msg_sms('+ opt +')');
        } else {
            notify("<?php echo $this->lang->line('dataincomplete'); ?>", null, "warning");
        }
    }

    function send_new_msg_sms(opt) {
        wait("body",30);
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>messagerie/send_new_msg_sms",
                data: {
                    sendto: get_validate_phone_no_list(),
                    message: $('#new_sms_message_content').val(),
                    remarque: $('#sms_remarque').val(),
                    opt: opt
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        ajaxview('<?php echo base_url(); ?>messagerie/sms_list');
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            unwait();
            notify("Code err : " + err, null, "error");
        }
    }

</script>

