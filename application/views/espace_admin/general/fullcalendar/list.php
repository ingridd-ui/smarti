<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('eventplanning'); ?></h3>
    </div>

    <form id="frm_fullcalendar" role="form" action="#" class="form-horizontal">
        <ul class="nav nav-tabs">
            <li class="active"><a data-toggle="tab" href="#tab_private"><?php echo $this->lang->line('listeevent'); ?></a></li>
            <li><a data-toggle="tab" href="#tab_creation"><?php echo $this->lang->line('creation'); ?></a></li>
            <li><a data-toggle="tab" href="#tab_config"><?php echo $this->lang->line('config'); ?></a></li>
            <li class="dropdown"> <a class="dropdown-toggle" data-toggle="dropdown" href="#"> <?php echo $this->lang->line('menu'); ?> <span class="caret"></span> </a>
                <ul class="dropdown-menu" role="menu">
                    <li><a class="disabled" href="javascript:"><?php echo $this->lang->line('new'); ?></a></li>
                    <li><a class="disabled" href="javascript:"><?php echo $this->lang->line('refresh'); ?></a></li>
                    <li class="divider"></li>
                    <li><a onclick="closepopupform()" href="javascript:"><?php echo $this->lang->line('close'); ?></a></li>
                </ul>
            </li>
        </ul>             
        <div class="tab-content mgbt-xs-20">
            <div id="tab_private" class="tab-pane active">
                <table class="table table-hover" id="table_event_list">
                    <thead>
                        <tr>
                            <th class="ac">#</th>
                            <th><?php echo $this->lang->line('description'); ?></th>
                            <th class="ac"><?php echo $this->lang->line('datedebut'); ?></th>
                            <th class="ac"><?php echo $this->lang->line('datefin'); ?></th>
                            <th class="ac"><?php echo $this->lang->line('accessibility'); ?></th>
                            <th class="ac"><?php echo $this->lang->line('repetitive'); ?></th>
                            <th style="max-width: 200px;" class="ac"><?php echo $this->lang->line('action'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($recordSet) {
                            $i = 0;
                            foreach ($recordSet as $row) {
                                $isPublic = ($row->isPublic) ? 'checked="checked"':'';
                                $isRepetitive = ($row->isRepetitive) ? 'checked="checked"' : "";
                                $enabled = ($row->createdBy==$idUser) ? 'data-code="'. $row->id.'"': 'disabled="disabled"'
                                ?>
                                <tr>
                                    <td class="ac"><?php echo ++$i; ?></td>
                                    <td><?php echo $row->description; ?></td>
                                    <td class="ac"><?php echo gl_format_date($row->dateDebut); ?></td>
                                    <td class="ac"><?php echo gl_format_date($row->dateFin); ?></td>
                                    <td class="ac"><input data-on-text="<?php echo $this->lang->line('public'); ?>"  
                                               data-off-text=" <?php echo $this->lang->line('private'); ?>" 
                                               name="switcher" type="checkbox" 
                                               data-wrapper-class="success"
                                               data-size="mini" data-rel="switch"
                                               <?php echo $isPublic; ?> 
                                               id="accessibility_<?php echo $row->id; ?>"
                                               />
                                    </td>
                                    <td class="ac"><input data-on-text="<?php echo $this->lang->line('yes'); ?>"  
                                               data-off-text=" <?php echo $this->lang->line('no'); ?>" 
                                               name="switcher" type="checkbox" 
                                               data-wrapper-class="success"
                                               data-size="mini" data-rel="switch"
                                               <?php echo $isRepetitive; ?> 
                                               id="repetitive_<?php echo $row->id; ?>"
                                               />
                                    </td>
                                    <td class="ac">
                                        <button type="button" <?php echo $enabled; ?> class='btn btn-xs btn-primary' onclick="edit_fullcalendar(this)" 
                                                title="<?php echo $this->lang->line('edit'); ?>" 
                                                id="calendar_edit_<?php echo $row->id; ?>"> 
                                            <i class='fa fa-pencil'></i> 
                                        </button> 
                                        <button type="button" <?php echo $enabled; ?> onclick="conf_fullcalendar_delete(this)"
                                                class='btn btn-xs btn-danger' 
                                                title="<?php echo $this->lang->line('delete'); ?>" 
                                                id="calendar_del_<?php echo $row->id; ?>"> 
                                            <i class='fa fa-trash-o'></i> 
                                        </button> 
                                    </td>
                                </tr>
                                <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div id="tab_creation" class="tab-pane">
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('description'); ?></label>
                            <div class="col-sm-7 controls">
                                <input class="validate[required, maxSize[24]]" type="text"  id="cal_description" name="cal_description" placeholder="<?php echo $this->lang->line('description'); ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line("datedebut"); ?></label>
                            <div class="col-sm-7 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input id="cal_datedebut" name="cal_datedebut" class="datepicker no-bd validate[required]]" type="text"  placeholder="<?php echo $this->lang->line('datedebut'); ?>">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line("datefin"); ?></label>
                            <div class="col-sm-7 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input id="cal_datefin" name="cal_datefin" class="datepicker no-bd validate[required]]" type="text" placeholder="<?php echo $this->lang->line('datefin'); ?>">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('repetitive'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="cal_repetitive" name="cal_repetitive" data-on-text="<?php echo $this->lang->line('yes'); ?>"  
                                       data-off-text=" <?php echo $this->lang->line('no'); ?>" 
                                       name="switcher" type="checkbox" 
                                       data-wrapper-class="success"
                                       data-size="mini" data-rel="switch"
                                       />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('accessibility'); ?></label>
                            <div class="col-sm-7 controls">
                                <input id="cal_accessibility" name="cal_accessibility" data-on-text="<?php echo $this->lang->line('public'); ?>"  
                                       data-off-text="<?php echo $this->lang->line('private'); ?>" 
                                       name="switcher" type="checkbox" 
                                       data-wrapper-class="success"
                                       data-size="mini" data-rel="switch"
                                       id=""
                                       />
                            </div>
                        </div>
                        <br/>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"></label>
                            <div class="col-sm-7 controls">
                                <button onclick="confSavenew_event();" type="button" class="btn btn-primary"><?php echo $this->lang->line('save'); ?></button>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
            <div id="tab_config" class="tab-pane">
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
        jQuery(document).ready(function ($) {
            var oTable = $("#table_event_list").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
                "iDisplayLength": 5,
                "aLengthMenu": [5, 10, 25, 50, 100],
                "sPaginationType": "full_numbers", "aoColumns":
                        [
                            null,
                            null,
                            null,
                            null,
                            null,
                            null,
                            {"bSortable": false}
                        ]
            });
            $("[name='switcher'],[name='cal_repetitive'],[name='cal_accessibility'] ").bootstrapSwitch();
            $(".datepicker").datepicker({
                language: '<?php echo $this->session->userdata('language'); ?>',
                format: 'dd/mm/yyyy',
                autoclose: true
            });
        });

        function fullcalendar_leaveandrefresh_fct() {
            if ($("#fullcalendar_leaveandrefresh").is(":checked")) {
                ajaxview('<?php echo base_url(); ?>administration/index');
            }
            closepopupform();

        }

        function confSavenew_event() {
            if ($("#frm_fullcalendar").validationEngine("validate")) {
                confirmbox("savenew_event()");
            }
        }



        function savenew_event() {
            $.ajax({
                type: "POST",
                data: {
                    description: $("#cal_description").val(),
                    dateDebut: $("#cal_datedebut").val(),
                    dateFin: $("#cal_datefin").val(),
                    isRepetitive: $("#cal_repetitive").bootstrapSwitch("state"),
                    isPublic: $("#cal_accessibility").bootstrapSwitch("state"),
                },
                url: "<?php echo base_url() . "general/savenew_fullcalendar"; ?>",
                success: function (data) {
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                if ($("#fullcalendar_leaveandrefresh").is(":checked")) {
                                    ajaxview('<?php echo base_url(); ?>administration/index');
                                    closepopupform();
                                }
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

        function conf_fullcalendar_delete(me) {
            confirmbox("fullcalendar_delete('" + $(me).attr("id") + "')");
        }

        function fullcalendar_delete(meID) {
            var code = $("#" + meID).attr("data-code");
            try {
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url() ?>general/delete_fullcalendar",
                    data: {
                        code: code
                    },
                    success: function (data) {
                        result = isjson(data);
                        if (result && $.trim(result.status) == "success") {
                            var oTable = $("#table_event_list").DataTable();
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

            }
        }
        
        function edit_fullcalendar(me){
            if (!$("#edit_cal_description").length) {
                    var tr = $(me).parent().parent();

                    var v = $(tr).find("td:eq(1)").text();
                    $($(tr).find("td:eq(1)")).empty().append('<input type="text" class="width-100 validate[required, maxSize[24]]" data-previewvalue="' + v + '" value="' + v + '" id="edit_cal_description" name="edit_cal_description"/>');
                    
                    var v = $(tr).find("td:eq(2)").text();
                    var d = '<div class="input-group input-border"> \
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span> \
                                    <input data-previewvalue="'+ v +'" value="'+ v +'" id="edit_cal_datedebut" name="edit_cal_datedebut" class="datepicker no-bd validate[required]]" type="text"  placeholder="<?php echo $this->lang->line('datedebut'); ?>">\
                                </div>';
                    $($(tr).find("td:eq(2)")).empty().append(d);
                    
                    var d = '<div class="input-group input-border"> \
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span> \
                                    <input data-previewvalue="'+ v +'" value="'+ v +'" id="edit_cal_datefin" name="edit_cal_datefin" class="datepicker no-bd validate[required]]" type="text"  placeholder="<?php echo $this->lang->line('datefin'); ?>">\
                                </div>';
                    $($(tr).find("td:eq(3)")).empty().append(d);
                    
                    
                    $(me).attr("title", "<?php echo $this->lang->line("save"); ?>");
                    $(me).find("i").attr("class", "fa fa-save");
                    $(me).attr("onclick", "conf_update_event(this)");

                    var canceller = "#calendar_del_" + $(me).attr("data-code");

                    $(canceller).attr("onclick", "cancel_edit_event(this)");
                    $(canceller).find("i").attr("class", "fa fa-times");
                    $(canceller).attr("title", "<?php echo $this->lang->line("cancel"); ?>");
                    
                    $("#edit_cal_datefin, #edit_cal_datedebut").datepicker({
                        language: '<?php echo $this->session->userdata('language'); ?>',
                        format: 'dd/mm/yyyy',
                        autoclose: true
                    });
                    
                } else {
                    notify("<?php echo $this->lang->line('rowbeingedit'); ?>", null, "error");
                }
        }
        
        function cancel_edit_event(me){
             var tr = $(me).parent().parent();

                v = $("#edit_cal_description").attr("data-previewvalue");
                $(tr).find("td:eq(1)");
                $($(tr).find("td:eq(1)")).empty().text(v);
                
                v = $("#edit_cal_datedebut").attr("data-previewvalue");
                $($(tr).find("td:eq(2)")).empty().text(v);

                v = $("#edit_cal_datefin").attr("data-previewvalue");
                $($(tr).find("td:eq(3)")).empty().text(v);
                
                
                $(me).attr("title", "<?php echo $this->lang->line("delete"); ?>");
                $(me).find("i").attr("class", "fa fa-trash-o");
                $(me).attr("onclick", "conf_fullcalendar_delete(this)");

                var edit = "#calendar_edit_" + $(me).attr("data-code");

                $(edit).attr("onclick", "edit_fullcalendar(this)");
                $(edit).find("i").attr("class", "fa fa-pencil");
                $(edit).attr("title", "<?php echo $this->lang->line("edit"); ?>");
        }
        
        function conf_update_event(me){
            if ($("#frm_fullcalendar").validationEngine("validate")) {
                confirmbox("update_event('#"+ $(me).attr("id") +"')");
            }
        }
        
        function update_event(me) {
            $.ajax({
                type: "POST",
                data: {
                    target: $(me).attr("data-code"),
                    description: $("#edit_cal_description").val(),
                    dateDebut: $("#edit_cal_datedebut").val(),
                    dateFin: $("#edit_cal_datefin").val(),
                    isRepetitive: $("#repetitive_"+$(me).attr("data-code")).bootstrapSwitch("state"),
                    isPublic: $("#accessibility_"+$(me).attr("data-code")).bootstrapSwitch("state"),
                },
                url: "<?php echo base_url() . "general/update_fullcalendar"; ?>",
                success: function (data) {
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                var tr = $(me).parent().parent();
                                v = $("#edit_cal_description").val();
                                $(tr).find("td:eq(1)");
                                $($(tr).find("td:eq(1)")).empty().text(v);

                                v = $("#edit_cal_datedebut").val();
                                $($(tr).find("td:eq(2)")).empty().text(v);

                                v = $("#edit_cal_datefin").val();
                                $($(tr).find("td:eq(3)")).empty().text(v);

                                del = "calendar_del_" + $(me).attr("data-code");
                                
                                $(del).attr("title", "<?php echo $this->lang->line("delete"); ?>");
                                $(del).find("i").attr("class", "fa fa-trash-o");
                                $(del).attr("onclick", "conf_fullcalendar_delete(this)");


                                $(me).attr("onclick", "edit_fullcalendar(this)");
                                $(me).find("i").attr("class", "fa fa-pencil");
                                $(me).attr("title", "<?php echo $this->lang->line("edit"); ?>");
                                
                                if ($("#fullcalendar_leaveandrefresh").is(":checked")) {
                                    ajaxview('<?php echo base_url(); ?>administration/index');
                                    closepopupform();
                                }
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
        




</script>
<style type="text/css">
    .tab-pane{
        min-height: 300px;
        padding-top: 10px;
    }
</style>