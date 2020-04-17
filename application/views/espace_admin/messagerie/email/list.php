<link href="<?php echo base_url(); ?>public/plugins/bootstrap-wysiwyg/css/wysiwyg.css" rel="stylesheet" type="text/css">
<script type="text/javascript" src="<?php echo base_url(); ?>public/plugins/bootstrap-wysiwyg/js/wysiwyg.js"></script> 
<script type="text/javascript" src="<?php echo base_url(); ?>public/plugins/bootstrap-wysiwyg/js/bwysiwyg.js"></script>


<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>messagerie')"><span class="fa fa-home"></span> <?php echo $this->lang->line('MESSAGERIE'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('email'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div class="vd_content-section clearfix"> <!-- Main content start -->
    <div class="panel widget">
        <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-envelope-o"></i> 
                </span><?php echo $this->lang->line('message'); ?></h3>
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
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>messagerie/email_list')" > <i class="fa fa-refresh"></i> </div>
            </div>
        </div>

        <ul class="nav nav-tabs">
            <li class="active"><a data-toggle="tab" href="#tab_sent_messages"><i class="fa fa-send"></i> <?php echo $this->lang->line('sendbox'); ?></a></li>
            <li class=""><a data-toggle="tab" href="#tab_draft_box"><i class="fa fa-archive"></i> <?php echo $this->lang->line('draftbox'); ?></a></li>
            <li class=""><a data-toggle="tab" href="#tab_new_message"><i class="icon-feather"></i> <?php echo $this->lang->line('newmessage'); ?></a></li>

        </ul>              
        <div class="tab-content mgbt-xs-20">
            <div id="tab_sent_messages" class="tab-pane active">
                <table  data-totalRow ="0" class="table table-hover" id="msg_list_sent_messages">
                    <thead>
                        <tr>
                            <th class="ac">
                                #
                            </th>
                            <th>
                                <?php echo $this->lang->line('message'); ?>
                            </th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($rsMsg) {
                            $i = 1;
                            foreach ($rsMsg as $row) {
                                if (!is_null($row->dateEnvoie)) {
                                    ?>
                                    <tr>
                                        <td class="ac vam"><?php echo $i++; ?></td>
                                        <td class="vam">
                                            <div>
                                                <p style="line-height: 1.7;">
                                                    <?php echo $row->recepteur; ?>  
                                                </p>
                                                <p class="">
                                                    <i><?php echo $row->sujet; ?></i>
                                                </p>

                                                <p>
                                                    <?php echo $row->message; ?>
                                                    <span><i>(<?php echo gl_format_date($row->dateEnvoie); ?>)</i></span>
                                                </p>
                                            </div>
                                        </td>
                                        <td  class="ac vam">
                                            <button disabled type="button" class="btn btn-primary btn-sm"><i class="fa fa-mail-forward"></i></button>
                                            <button type="button" data-target="<?php echo $row->id; ?>" id="del_email_sent_<?php echo $row->id; ?>" onclick="conf_delete_email(this)" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i></button>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div id="tab_draft_box" class="tab-pane"> 
                <table  data-totalRow ="0" class="table table-hover" id="msg_list_draft_messages">
                    <thead>
                        <tr>
                            <th class="ac">
                                #
                            </th>
                            <th>
                                <?php echo $this->lang->line('message'); ?>
                            </th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($rsMsg) {
                            $i = 1;
                            foreach ($rsMsg as $row) {
                                if (is_null($row->dateEnvoie)) {
                                    ?>
                                    <tr>
                                        <td class="ac vam"><?php echo $i++; ?></td>
                                        <td class="vam">
                                            <div>
                                                <p style="line-height: 1.7;">
                                                    <?php echo $row->recepteur; ?>  
                                                </p>
                                                <p class="">
                                                    <i><?php echo $row->sujet; ?></i>
                                                </p>

                                                <p>
                                                    <?php echo $row->message; ?>
                                                    <span><i>(<?php echo gl_format_date($row->createdOn); ?>)</i></span>
                                                </p>
                                            </div>
                                        </td>
                                        <td  class="ac vam">
                                            <button type="button" disabled class="btn btn-sm btn-info"><i class="fa fa-pencil"></i></button>
                                            <button type="button" data-target="<?php echo $row->id; ?>" id="send_drf_email_<?php echo $row->id; ?>" onclick="conf_send_draftemail(this)" class="btn btn-sm btn-primary"><i class="fa fa-send"></i></button>
                                            <button type="button" data-target="<?php echo $row->id; ?>" id="del_drf_email_<?php echo $row->id; ?>" onclick="conf_delete_draftemail(this)" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i></button>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div id="tab_new_message" class="tab-pane">
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel widget light-widget">

                            <div class="panel-body">
                                <form id="frm_new_msg_email" action="#" role="form" class="form-horizontal">
                                    <div class="form-group clearfix">
                                        <label class="col-sm-2 control-label"><?php echo $this->lang->line('from'); ?></label>
                                        <div class="col-sm-10 controls">
                                            <input type="text" placeholder="someone@example.com" value="<?php echo $email_from ?>" readonly class="input-border-btm" id="email-input">
                                        </div>
                                    </div>
                                    <div class="form-group clearfix">
                                        <label class="col-sm-2 control-label"><a onclick="show_email_sento_form(this)" href="javascript:"><i class="fa fa-magic"></i>  <?php echo $this->lang->line('to'); ?></a></label>
                                        <div class="col-sm-10 controls">
                                            <input type="text" placeholder="someone@example.com" class="input-border-btm" id="msg_send_to_email">
                                        </div>
                                    </div>
                                    <div class="form-group  clearfix">
                                        <label class="col-sm-2 control-label"><?php echo $this->lang->line('subjet'); ?></label>
                                        <div class="col-sm-10 controls">
                                            <input type="text" placeholder="<?php echo $this->lang->line('subjet'); ?>" class="input-border-btm" id="msg_send_to_subjet">
                                        </div>
                                    </div>
                                    <br>
                                    <div class="form-group">
                                        <div class="col-sm-12 controls">
                                            <textarea id="new_message_content" style="height: 200px;" class="width-100" placeholder="<?php echo $this->lang->line('message'); ?>"></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group form-actions">
                                        <div class="col-sm-12">
                                            <button class="btn vd_btn vd_bg-green vd_white" onclick="cont_send_new_msg_email(this)" type="button"><i class="fa fa-envelope append-icon"></i> <?php echo $this->lang->line('send'); ?></button>
                                            <button class="btn vd_btn vd_bg-yellow vd_white"  onclick="conf_save_as_draft(this)" type="button"><i class="fa fa-archive append-icon"></i> <?php echo $this->lang->line('savetodraft'); ?></button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <!-- panel-body  --> 

                        </div>
                        <!-- panel --> 
                    </div>
                </div>
                <!-- col-md-8 --> 
            </div>
        </div>

    </div>     
    <div class="panel-footer ar">
    </div>
</div> <!-- Main content end -->

<style>
    .tab-content{
        padding-top: 10px;
    }
</style>
<script type="text/javascript">
                    var ajax_import_file_data = null;
                    jQuery(document).ready(function ($) {
                        if (!skipreadyfunction) {
                            var oTable = $("#msg_list_sent_messages, #msg_list_draft_messages").dataTable({
                                "language": {
                                    "url": "<?php echo base_url(); ?>public/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
                                "iDisplayLength": 10,
                                "aLengthMenu": [10, 25, 50, 100],
                                "sPaginationType": "full_numbers", "aoColumns":
                                        [
                                            null,
                                            null,
                                            {"bSortable": false}
                                        ]
                            });
                        }
                        clear_menu_errors();
                        setTimeout(function () {
                            $("#new_message_content").wysihtml5();
                        }, 2000);

                    });

                    skipreadyfunction = true;
                    
                    function conf_delete_email(me){
                        confirmbox('delete_email("'+ $(me).attr('id') +'")');
                    }
                    
                    function delete_email(me){
                        me = "#" + me;
                        try {
                            $.ajax({
                                type: "POST",
                                url: "<?php echo base_url() ?>messagerie/delete_email",
                                data: {
                                    target: $(me).attr("data-target")
                                },
                                success: function (data) {
                                    result = isjson(data);
                                    if (result && $.trim(result.status) == "success") {
                                        var tr = $(me).parent().parent();
                                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                        var oTable = $("#msg_list_sent_messages").DataTable();
                                        oTable.row($(me).parent().parent())
                                                .remove()
                                                .draw();

                                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");

                                    } else {
                                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                                    }
                                }
                            });
                        } catch (err) {
                            notify("Code err : " +err, null, "error");
                        }
                    }
                    
                    function show_email_sento_form(me){
                        ajaxpopupform("<?php echo base_url(); ?>messagerie/get_email_sento_form")
                    }
                    
                    function get_validate_email_list(){
                        var list_email = $("#msg_send_to_email").val();
                        var ar = list_email.split(' ');
                        var valid_email = '';
                        if(ar.length>0){
                            for(i=0; i<ar.length; i++){
                                if(is_valid_email(ar[i])){
                                    valid_email += ar[i] + ',';
                                }
                            }
                             return rtrim(valid_email,',');
                        }else{
                            return '';
                        }
                    }
                    
                    function conf_save_as_draft(){
                        if(get_validate_email_list() !=='' && $('#new_message_content').val() !==''){
                            confirmbox('save_as_draft()');
                        }else{
                            notify("<?php echo $this->lang->line('dataincomplete'); ?>", null, "warning");
                        }
                    }
                    
                    function save_as_draft(me){
                        me = "#" + me;
                        wait("body");
                        try {
                            $.ajax({
                                type: "POST",
                                url: "<?php echo base_url() ?>messagerie/save_email_as_draft",
                                data: {
                                    sendto: get_validate_email_list(),
                                    subject: $('#msg_send_to_subjet').val(),
                                    message:  $('#new_message_content').val()
                                },
                                success: function (data) {
                                    unwait();
                                    result = isjson(data);
                                    if (result && $.trim(result.status) == "success") {
                                        ajaxview('<?php echo base_url(); ?>messagerie/email_list');
                                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                    } else {
                                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                                    }
                                }
                            });
                        } catch (err) {
                            unwait();
                            notify("Code err : " +err, null, "error");
                        }
                    }
                    
                    function conf_delete_draftemail(me){
                        confirmbox('delete_draftemail("'+ $(me).attr('id') +'")');
                    }
                    
                    function delete_draftemail(me){
                        me = "#" + me;
                        try {
                            $.ajax({
                                type: "POST",
                                url: "<?php echo base_url() ?>messagerie/delete_email",
                                data: {
                                    target: $(me).attr("data-target")
                                },
                                success: function (data) {
                                    result = isjson(data);
                                    if (result && $.trim(result.status) == "success") {
                                        var tr = $(me).parent().parent();
                                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                        var oTable = $("#msg_list_draft_messages").DataTable();
                                        oTable.row($(me).parent().parent())
                                                .remove()
                                                .draw();

                                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");

                                    } else {
                                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                                    }
                                }
                            });
                        } catch (err) {
                            notify("Code err : " +err, null, "error");
                        }
                    }
                    
                    function cont_send_new_msg_email(){
                        if(get_validate_email_list() !=='' && $('#new_message_content').val() !==''){
                            confirmbox('send_new_msg_email()');
                        }else{
                            notify("<?php echo $this->lang->line('dataincomplete'); ?>", null, "warning");
                        }
                    }
                    
                    function send_new_msg_email(){
                        wait("body");
                        try {
                            $.ajax({
                                type: "POST",
                                url: "<?php echo base_url() ?>messagerie/send_new_msg_email",
                                data: {
                                    sendto: get_validate_email_list(),
                                    subject: $('#msg_send_to_subjet').val(),
                                    message:  $('#new_message_content').val()
                                },
                                success: function (data) {
                                    unwait();
                                    result = isjson(data);
                                    if (result && $.trim(result.status) == "success") {
                                        ajaxview('<?php echo base_url(); ?>messagerie/email_list');
                                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                    } else {
                                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                                    }
                                }
                            });
                        } catch (err) {
                            unwait();
                            notify("Code err : " +err, null, "error");
                        }
                    }
                    
                    
                    function conf_send_draftemail(me){
                        confirmbox('send_draftemail("'+ $(me).attr('id') +'")');
                    }
                    
                    function send_draftemail(me){
                        me = "#" + me;
                        wait("body");
                        try {
                            $.ajax({
                                type: "POST",
                                url: "<?php echo base_url() ?>messagerie/send_draftemail",
                                data: {
                                    target: $(me).attr("data-target")
                                },
                                success: function (data) {
                                    unwait();
                                    result = isjson(data);
                                    if (result && $.trim(result.status) == "success") {
                                        ajaxview('<?php echo base_url(); ?>messagerie/email_list');
                                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                    } else {
                                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                                    }
                                }
                            });
                        } catch (err) {
                            unwait();
                            notify("Code err : " +err, null, "error");
                        }
                    }
                    


</script>
