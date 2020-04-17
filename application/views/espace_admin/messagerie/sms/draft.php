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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('draftbox'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"><i class="fa fa-wrench"></i> <?php echo $this->lang->line('critererecherche'); ?></h3>
            <div class="vd_panel-menu">
                <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
            </div>
        </div>
        <div class="panel-body" style="display: block; padding: 10px 0 0;">
            <div class="tab-content mgbt-xs-20">
                <div id="tab_para" class="tab-pane active">
                    <form id="aprl_stockt_para" class="form-horizontal">
                        <div class="row">
                            <div class="col-xs-12 col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("datecreation"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <div class="input-group input-border"> 
                                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                            <input value="<?php echo $dd ?>" id="sms_startdate" name="aprl_startdate" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("du"); ?> dd/mm/yyyy">
                                            <input value="<?php echo $df ?>" id="sms_enddate" name="aprl_enddate" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("au"); ?> dd/mm/yyyy">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="panel-footer ar">
                <button onclick="sms_historique_draft_search()" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
            </div>  
        </div>
    </div>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-envelope-o"></i> 
                </span><?php echo $this->lang->line('draftbox'); ?></h3>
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
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>messagerie/sms_draft')" > <i class="fa fa-refresh"></i> </div> 
            </div>
        </div>

        <div class="tab-content mgbt-xs-20">
            <div style="padding-top:10px;" id="tab_draft_box" class="tab-pane active"> 
                <table  data-totalRow ="0" class="table table-hover" id="msg_list_draft_messages">
                    <thead>
                        <tr>
                            <th class="ac">
                                #
                            </th>
                            <th>
                                <?php echo $this->lang->line('message'); ?>
                            </th>
                            <th><?php echo $this->lang->line('remarque'); ?></th>
                            <th class="ac"><?php echo $this->lang->line('ac'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($rsMsg) {
                            $i = 1;
                            foreach ($rsMsg as $row) {
                                    $to = explode(',', $row->recepteur);
                                    $_to ='';
                                    if($to){
                                        foreach ($to as $no) {
                                            $_to .= "<span class='label label-info'>".$no."</span>";
                                        }
                                    }
                                    ?>
                                    <tr>
                                        <td class="ac vam"><?php echo $i++; ?></td>
                                        <td class="vam">
                                            <div>
                                                <p style="font-size: 16px; line-height: 1.7;">
                                                    <?php echo $_to; ?>
                                                </p>
                                                <p>
                                                    <?php echo $row->message; ?>
                                                    <span><i>(<?php echo $row->createdOn; ?>)</i></span>
                                                </p>
                                            </div>
                                        </td>
                                        <td><?php echo $row->remarque; ?></td>
                                        <td  class="ac vam">
                                            <button type="button" disabled class="btn btn-sm btn-info"><i class="fa fa-pencil"></i></button>
                                            <button type="button" data-target="<?php echo $row->id; ?>" id="send_drf_sms_<?php echo $row->id; ?>" onclick="conf_send_draftsms(this)" class="btn btn-sm btn-primary"><i class="fa fa-send"></i></button>
                                            <button type="button" data-target="<?php echo $row->id; ?>" id="del_drf_sms_<?php echo $row->id; ?>" onclick="conf_delete_draftsms(this)" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i></button>
                                        </td>
                                    </tr>
                                    <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>     
    <div class="panel-footer">
    </div>
</div> <!-- Main content end -->
<style>
    .label{
        margin-left: 2px !important;
    }
</style>
<script type="text/javascript">
    var ajax_import_file_data = null;
    jQuery(document).ready(function ($) {
        if (!skipreadyfunction) {
            var oTable = $("#msg_list_draft_messages").dataTable({
                "language": {
                    "url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
                "iDisplayLength": 10,
                "aLengthMenu": [10, 25, 50, 100],
                "sPaginationType": "full_numbers"
            });
             $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
        }
    });

    skipreadyfunction = true;

    function conf_delete_draftsms(me) {
        confirmbox('delete_draftsms("' + $(me).attr('id') + '")');
    }

    function delete_draftsms(me) {
        me = "#" + me;
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>messagerie/delete_sms",
                data: {
                    target: $(me).attr("data-target")
                },
                success: function (data) {
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        var tr = $(me).parent().parent();
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        var oTable = $("#msg_list_draft_messages").DataTable();
                        oTable.row($(me).parents('tr'))
                                .remove()
                                .draw();
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            notify("Code err : " + err, null, "error");
        }
    }

    function conf_send_draftsms(me) {
        confirmbox('send_draft_sms("' + $(me).attr('id') + '")');
    }

    function send_draft_sms(me) {
        me = "#" + me;
        wait("body", 30);
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>messagerie/send_draft_sms",
                data: {
                    target: $(me).attr("data-target")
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

    function sms_historique_draft_search() {
        para = 'dd='+$('#sms_startdate').val()+'&df='+$('#sms_enddate').val();
        ajaxview('<?php echo base_url(); ?>messagerie/sms_draft',null, para);
    }

</script>

