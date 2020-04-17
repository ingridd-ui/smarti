<div id="staff_form_salaire" data-delete-current-staffile="false" data-have-profile-picture="<?php echo (isset($record) && $record->picture != "") ? $record->picture : ""; ?>" style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-book"></i> 
            </span><?php echo $this->lang->line("userguide"); ?></h3>
        <div class="vd_panel-menu">
            <div  class="menu entypo-icon" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>

        <ul style="margin-bottom: 10px;" class="nav nav-tabs">
            <li id="li_ug_topic" class="active"><a data-toggle="tab" href="#ug_topic"><?php echo $this->lang->line('topic'); ?></a></li>
            <li id="li_relatedtopic" class=""><a data-toggle="tab"  href="#ug_relatedtopic"><?php echo $this->lang->line('relatedtopic'); ?></a></li>
            <li id="li_ug_video" class=""><a  data-toggle="tab" href="#ug_video"><?php echo $this->lang->line('videolink'); ?></a></li>
            <li id="li_ug_topic_content" class=""><a data-toggle="tab" href="#tab_ug_topic_content"><?php echo $this->lang->line('content'); ?></a></li>

        </ul>


        <div style="margin-bottom: 0px;" class="tab-content">
            <div id="ug_topic" class="tab-pane active"> 
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="thumbnail hide" id="row_add_topic">
                            <div class="row">
                                <div class="col-xs-12 col-sm-4 col-md-4">
                                    <select id="list_module" class="width-100" placeholder="<?php echo $this->lang->line("module"); ?>">
                                        <option></option>
                                        <?php
                                        if ($moduleList) {
                                            foreach ($moduleList as $row) {
                                                ?>
                                                <option value="<?php echo $row->id; ?>"><?php echo $this->lang->line($row->code); ?></option>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-xs-12 col-sm-2 col-md-2">
                                    <select id="language" class="width-100" placeholder="<?php echo $this->lang->line("langue"); ?>">
                                        <option></option>
                                        <?php
                                        $lang = explode(",", $this->config->item("sys_supported_language"));
                                        if ($lang) {
                                            foreach ($lang as $l) {
                                                echo '<option value="' . $l . '">' . $this->lang->line($l) . '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-xs-12 col-sm-4 col-md-4">
                                    <input id="description" type="text" placeholder="<?php echo $this->lang->line('description'); ?>" />
                                </div>
                                <div  class="col-xs-12 col-sm-2 col-md-2">
                                    <a href="javascript:" onclick="saveTopic(this)" class="btn btn-primary btn-xs"><i class="fa fa-save"></i></a>
                                    <a onclick="hide_row_add_topic(this)" href="javascript:" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a>
                                </div>
                            </div>
                        </div>
                        <table id="table_list_topic" data-current-target="" class="table table-hover" >
                            <thead>
                                <tr>
                                    <th class="ac" style="max-width:30px;">#</th>
                                    <th><?php echo $this->lang->line('module') ?></th>
                                    <th><?php echo $this->lang->line('langue'); ?></th>
                                    <th><?php echo $this->lang->line('description'); ?></th>
                                    <th class="ac"><a onclick="show_row_add_topic(this)" class="btn btn-primary btn-xs" href="javascript:" type="button"><i class="fa fa-plus"></i></a></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                if ($list_topic) {
                                    foreach ($list_topic as $row) {
                                        ?>
                                        <tr>
                                            <td class="ac"><?php echo $i++; ?></td>
                                            <td><?php echo $this->lang->line($row->moduleCode); ?></td>
                                            <td><?php echo $row->langue; ?></td>
                                            <td><?php echo $row->description; ?></td>
                                            <td>
                                                <div class="width-100 ac">
                                                    <button type="button" class='btn btn-xs btn-primary' 
                                                            title="<?php echo $this->lang->line('edit'); ?>" 
                                                            data-target="<?php echo $row->id; ?>" 
                                                            data-language ="<?php echo $row->langue; ?>"
                                                            data-module="<?php echo $row->idUgmodule; ?>"
                                                            id="ug_edi_<?php echo $row->id; ?>"
                                                            onclick='edit_ug_topic(this)'> 
                                                        <i class='fa fa-pencil'></i> 
                                                    </button>

                                                    <button type="button" data-target ="<?php echo $row->id; ?>" 
                                                            title="<?php echo $this->lang->line('delete'); ?>" 
                                                            class='btn btn-xs btn-danger' 
                                                            id="ug_del_<?php echo $row->id; ?>" 
                                                            onclick='conf_del_ug_topic(this)'> 
                                                        <i class='fa fa-trash-o'></i> 
                                                    </button>
                                                </div>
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


            <div id="ug_relatedtopic" class="tab-pane">
                <div class="thumbnail " id="row_add_topic">
                    <div class="row">

                        <div class="col-xs-12 col-sm-4 col-md-4">
                            <select id="related_list_topic_x" onchange="get_related_topic(this)" class="width-100" placeholder="<?php echo $this->lang->line("topic"); ?>">
                                <option></option>
                                <?php
                                if ($list_topic) {
                                    foreach ($list_topic as $row) {
                                        ?>
                                        <option value="<?php echo $row->id; ?>"><?php echo $row->description ?></option>
                                        <?php
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-xs-12 col-sm-4 col-md-4">
                            <div id="div_add_related" class="input-group">
                                <select id="related_list_topic_y" class="width-100" placeholder="<?php echo $this->lang->line("relatedtopic"); ?>">
                                    <option></option>
                                    <?php
                                    if ($list_topic) {
                                        foreach ($list_topic as $row) {
                                            ?>
                                            <option value="<?php echo $row->id; ?>"><?php echo $row->description ?></option>
                                            <?php
                                        }
                                    }
                                    ?>
                                </select>
                                <span class="input-group-btn">
                                    <button class="btn btn-primary btn-sm" type="button" onclick="add_related_topic(this)"><i class="fa fa-plus"></i></button>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <table id="table_list_related_topic" data-current-target="" class="table table-hover" >
                    <thead>
                        <tr>
                            <th><?php echo $this->lang->line('description'); ?></th>
                            <th class="ac"></th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
            <div id="ug_video" class="tab-pane">
                <form id="ug_upload_movie_form" action="<?php echo base_url(); ?>general/ug_video_upload" enctype="multipart/form-data" method="post">
                    <div class="thumbnail " id="row_add_video">
                        <div class="row">

                            <div class="col-xs-12 col-sm-4 col-md-4">
                                <select id="related_list_topic_video" name="related_list_topic_video" onchange="get_video_list(this)" class="width-100" placeholder="<?php echo $this->lang->line("topic"); ?>">
                                    <option></option>
                                    <?php
                                    if ($list_topic) {
                                        foreach ($list_topic as $row) {
                                            ?>
                                            <option value="<?php echo $row->id; ?>"><?php echo $row->description ?></option>
                                            <?php
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-xs-12 col-sm-4 col-md-4">
                                <input  type="file" id="select_video" name="select_video" class="btn-primary btn-sm" />
                            </div>

                            <div class="col-xs-12 col-sm-4 col-md-4">
                                <div id="div_add_related" class="input-group">

                                    <input type="text" id="ug_video_title" name="ug_video_title" placeholder="<?php echo $this->lang->line("title"); ?>" />
                                             <span class="input-group-btn">
                                                 <button class="btn btn-primary btn-sm" onclick="save_new_video(this)" type="button"><i class="fa fa-plus"></i></button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <table id="table_list_video" data-current-target="" class="table table-hover" >
                        <thead>
                            <tr>
                                <th><?php echo $this->lang->line('title') ?></th>
                                <th class="ac"></th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </form>
            </div>
            <div id="tab_ug_topic_content" class="tab-pane">
                <div class="thumbnail " id="row_add_video">
                    <div class="row">
                        <div class="col-xs-12 col-sm-4 col-md-4">
                            <select onchange="get_ug_content(this)" id="list_topic_content" class="width-100" placeholder="<?php echo $this->lang->line("topic"); ?>">
                                <option></option>
                                <?php
                                if ($list_topic) {
                                    foreach ($list_topic as $row) {
                                        ?>
                                        <option value="<?php echo $row->id; ?>"><?php echo $row->description ?></option>
                                        <?php
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-xs-12 col-sm-4 col-md-4">
                            <div id="div_add_content" class="input-group">
                                <input type="text" id="ug_content_title" placeholder="<?php echo $this->lang->line("title"); ?>" />
                                <span class="input-group-btn">
                                    <button onclick="save_ug_content(this)" class="btn btn-primary btn-sm" type="button"><i class="fa fa-save"></i></button>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <textarea id="ug_topic_content" class="width-100 form-control" style="height:250px;"  rows="30" placeholder="Write your message here"></textarea>

            </div>
        </div>

</div>

<style>

</style>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/bootstrap-wysiwyg/js/wysiwyg.js"></script> 
<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/bootstrap-wysiwyg/js/bwysiwyg.js"></script>
<link href="<?php echo base_url(); ?>assets/plugins/bootstrap-wysiwyg/css/wysiwyg.css" rel="stylesheet" type="text/css">

<style>
    #staff_form_salaire .tab-pane{
        min-height: 400px !important;
    }
</style>
<script type="text/javascript">
                                        var video_file = null;
                                        jQuery(document).ready(function ($) {
                                            var oTable = $("#table_list_topic").dataTable({
                                                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                                echo $this->session->userdata('language');
                                ;
                                ?>.js"},
                                                "iDisplayLength": 5,
                                                "aLengthMenu": [5, 10, 15, 25, 50, 100],
                                                "sPaginationType": "full_numbers", "aoColumns":
                                                        [
                                                            null,
                                                            null,
                                                            null,
                                                            null,
                                                            {"bSortable": false}
                                                        ]
                                            });

                                            var oTable2 = $("#table_list_video").dataTable({
                                                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                                echo $this->session->userdata('language');
                                ;
                                ?>.js"},
                                                "iDisplayLength": 5,
                                                "aLengthMenu": [5, 10, 15, 25, 50, 100],
                                                "sPaginationType": "full_numbers", "aoColumns":
                                                        [
                                                            null,
                                                            {"bSortable": false}
                                                        ]
                                            });

                                            var oTable3 = $("#table_list_related_topic").dataTable({
                                                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                                echo $this->session->userdata('language');
                                ;
                                ?>.js"},
                                                "iDisplayLength": 5,
                                                "aLengthMenu": [5, 10, 15, 25, 50, 100],
                                                "sPaginationType": "full_numbers", "aoColumns":
                                                        [
                                                            null,
                                                            {"bSortable": false}
                                                        ]
                                            });



                                            $(".datepicker").datepicker({
                                                language: '<?php echo $this->session->userdata('language'); ?>',
                                                format: 'dd/mm/yyyy',
                                                autoclose: true
                                            });

                                            $("#list_module, #language, #related_list_topic_x, #related_list_topic_y, #related_list_topic_video, #list_topic_content").select2({allowClear: true});
                                            clear_select2error();

                                            $('#ug_topic_content').wysihtml5();


                                        });

                                        function show_row_add_topic(me) {
                                            $("#row_add_topic").fadeIn().removeClass("hide");
                                        }

                                        function hide_row_add_topic(me) {
                                            $("#row_add_topic").fadeOut().addClass("hide");
                                        }

                                        function saveTopic(me) {
                                            if ($("#list_module").val() == "" || $("#language").val() == "" || $("#description").val() == "") {
                                                notify("<?php echo $this->lang->line('dataincomplet'); ?>", null, "error");
                                                return 0;
                                            }
                                            try {
                                                $(me).button("loading");
                                                $.ajax({
                                                    type: "POST",
                                                    url: "<?php echo base_url() ?>general/save_new_topic",
                                                    data: {
                                                        module: $("#list_module").val(),
                                                        langue: $("#language").val(),
                                                        description: $("#description").val()
                                                    },
                                                    success: function (data) {
                                                        $(me).button("reset");
                                                        result = isjson(data);
                                                        if (result && $.trim(result.status) == "success") {
                                                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                                            var oTable = $("#table_list_topic").dataTable();
                                                            var a = oTable.fnAddData([
                                                                '<td><div class="ac width-100"> - </div></td>',
                                                                '<td>' + $("#list_module option:selected").text() + '</td>',
                                                                '<td>' + $("#language option:selected").text() + '</td>',
                                                                '<td>' + $("#description").val() + '</td>',
                                                                '<td><div class="ac width-100"> - </div></td>'
                                                            ]);
                                                            $("#description").val("");
                                                        } else {
                                                            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                                                        }
                                                    }
                                                });
                                            } catch (err) {
                                                $(me).button("reset");
                                                notify(err, null, "error");
                                            }
                                        }


                                        function conf_del_ug_topic(me) {
                                            confirmbox("del_ug_topic('" + $(me).attr("id") + "')");
                                        }

                                        function del_ug_topic(myid) {
                                            try {
                                                $.ajax({
                                                    url: "<?php echo base_url(); ?>general/del_ug_topic",
                                                    type: "post",
                                                    data: {
                                                        target_code: $("#" + myid).attr("data-target")
                                                    },
                                                    success: function (data) {
                                                        result = isjson(data);
                                                        if (result) {
                                                            if ($.trim(result.status) == "success") {
                                                                oTable = $("#table_list_topic").DataTable();
                                                                oTable.row($("#" + myid).parent().parent().parent())
                                                                        .remove()
                                                                        .draw();
                                                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                                            } else {
                                                                notify("<?php echo $this->lang->line('jsfailend'); ?> : " + err, null, "error");
                                                            }
                                                        } else {
                                                            notify("<?php echo $this->lang->line('jsserverencountererror'); ?> : " + err, null, "error");
                                                        }
                                                    }
                                                });
                                            } catch (err) {
                                                $(me).button("reset");
                                                notify("<?php echo $this->lang->line('jsserverencountererror'); ?> : " + err, null, "error");
                                            }
                                        }


                                        function edit_ug_topic(me) {
                                            if (!$("#edit_module").length) {
                                                var tr = $(me).parent().parent().parent();

                                                var v = $(tr).find("td:eq(1)").text();

                                                $(tr).find("td:eq(1)").empty();
                                                $($(tr).find("td:eq(1)")).append('<select type="text" data-previewvalue="' + v + '" id="edit_module" class="width-100" >' + $("#list_module").html() + '</select>');

                                                var v = $(tr).find("td:eq(2)").text();
                                                $(tr).find("td:eq(2)").empty();
                                                $($(tr).find("td:eq(2)")).append('<select type="text" data-previewvalue="' + v + '" id="edit_language" class="width-100" >' + $("#language").html() + '</select>');

                                                var v = $(tr).find("td:eq(3)").text();
                                                $(tr).find("td:eq(3)").empty();
                                                $($(tr).find("td:eq(3)")).append('<input type="text" data-previewvalue="' + v + '" value="' + v + '" class="width-100" id="edit_description" />');
                                                $("#edit_module").val($(me).attr("data-module"));
                                                $("#edit_language").val($(me).attr("data-language"));

                                                $("#edit_module, #edit_language").select2({allowClear: true});

                                                var rowId = $(me).attr("data-target");

                                                $(me).attr("title", "<?php echo $this->lang->line("save"); ?>");
                                                $(me).find("i").attr("class", "fa fa-save");
                                                $(me).attr("onclick", "update_ug_topic(this)");

                                                var canceller = "#ug_del_" + $(me).attr("data-target");

                                                $(canceller).find("i").attr("class", "fa fa-times");
                                                $(canceller).attr("onclick", "cancel_ug_topic(this)");
                                                $(canceller).attr("class", "btn btn-xs btn-warning");
                                                $(canceller).attr("title", "<?php echo $this->lang->line("cancel"); ?>");
                                            } else {
                                                notify("<?php echo $this->lang->line('rowbeingedit'); ?>", null, "error");
                                            }

                                        }


                                        function cancel_ug_topic(me) {
                                            var tr = $(me).parent().parent().parent();

                                            v = $("#edit_module").attr("data-previewvalue");
                                            $(tr).find("td:eq(1)").empty().text(v);

                                            v = $("#edit_language").attr("data-previewvalue");
                                            $(tr).find("td:eq(2)").empty().text(v);

                                            v = $("#edit_description").attr("data-previewvalue");
                                            $(tr).find("td:eq(3)").empty().text(v);

                                            $(me).attr("title", "<?php echo $this->lang->line("delete"); ?>");
                                            $(me).attr("class", "btn btn-xs btn-danger");
                                            $(me).attr("onclick", "conf_del_ug_topic(this)");
                                            $(me).find("i").attr("class", "fa fa-trash-o");
                                            var edit = "#ug_edi_" + $(me).attr("data-target");

                                            $(edit).attr("onclick", "edit_ug_topic(this)");
                                            $(edit).find("i").attr("class", "fa fa-pencil");
                                            $(edit).attr("title", "<?php echo $this->lang->line("edit"); ?>");
                                        }


                                        function update_ug_topic(me) {
                                            if ($("#edit_module").val() == "" || $("#edit_language").val() == "" || $("#edit_description").val() == "") {
                                                notify("<?php echo $this->lang->line('dataincomplet'); ?>", null, "error");
                                                return 0;
                                            }
                                            try {
                                                $(me).button("loading");
                                                $.ajax({
                                                    type: "POST",
                                                    url: "<?php echo base_url() ?>general/update_ug_topic",
                                                    data: {
                                                        target_code: $(me).attr("data-target"),
                                                        module: $("#edit_module").val(),
                                                        langue: $("#edit_language").val(),
                                                        description: $("#edit_description").val()
                                                    },
                                                    success: function (data) {
                                                        $(me).button("reset");
                                                        result = isjson(data);
                                                        if (result && $.trim(result.status) == "success") {
                                                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                                            var tr = $(me).parent().parent().parent();

                                                            v = $("#edit_module option:selected").text();
                                                            $(tr).find("td:eq(1)").empty().text(v);

                                                            v = $("#edit_language").val();
                                                            $(tr).find("td:eq(2)").empty().text(v);

                                                            v = $("#edit_description").val();
                                                            $(tr).find("td:eq(3)").empty().text(v);


                                                            $(me).attr("title", "<?php echo $this->lang->line("edit"); ?>");
                                                            $(me).attr("onclick", "edit_ug_topic(this)");
                                                            $(me).find("i").attr("class", "fa fa-pencil");

                                                            var del = "#ug_del_" + $(me).attr("data-target");

                                                            $(del).attr("onclick", "conf_del_ug_topic(this)");
                                                            $(del).find("i").attr("class", "fa fa-trash-o");
                                                            $(del).attr("title", "<?php echo $this->lang->line("delete"); ?>");
                                                            $(del).attr("class", "btn btn-xs btn-danger");


                                                        } else {
                                                            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                                                        }
                                                    }
                                                });
                                            } catch (err) {
                                                $(me).button("reset");
                                                notify(err, null, "error");
                                            }
                                        }

                                        function add_related_topic(me) {
                                            if ($("#related_list_topic_x").val() == $("#related_list_topic_y").val() || $("#related_list_topic_y").val() == "" || $("#related_list_topic_x").val() == "") {
                                                notify("<?php echo $this->lang->line('dataincomplet'); ?>", null, "error");
                                                return 0;
                                            }

                                            try {
                                                $(me).button("loading");
                                                $.ajax({
                                                    type: "POST",
                                                    url: "<?php echo base_url() ?>general/save_new_related_topic",
                                                    data: {
                                                        topic_x: $("#related_list_topic_x").val(),
                                                        topic_y: $("#related_list_topic_y").val()
                                                    },
                                                    success: function (data) {
                                                        $(me).button("reset");
                                                        result = isjson(data);
                                                        if (result && $.trim(result.status) == "success") {
                                                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                                            var oTable = $("#table_list_related_topic").dataTable();
                                                            var a = oTable.fnAddData([
                                                                '<td>' + $("#related_list_topic_y option:selected").text() + '</td>',
                                                                '<td><div class="ac width-100"> - </div></td>'
                                                            ]);
                                                        } else {
                                                            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                                                        }
                                                    }
                                                });
                                            } catch (err) {
                                                $(me).button("reset");
                                                notify(err, null, "error");
                                            }
                                        }

                                        function get_related_topic(me) {
                                            var oTable = $("#table_list_related_topic").dataTable();
                                            oTable.fnClearTable();
                                            if ($("#related_list_topic_x").val() == "") {
                                                notify("<?php echo $this->lang->line('dataincomplet'); ?>", null, "error");
                                                return 0;
                                            }

                                            try {
                                                $.ajax({
                                                    type: "POST",
                                                    url: "<?php echo base_url() ?>general/get_related_topic",
                                                    data: {
                                                        topic: $("#related_list_topic_x").val()
                                                    },
                                                    success: function (data) {
                                                        result = isjson(data);
                                                        if (result) {
                                                            var n = result.recordSet.length;
                                                            for (i = 0; i < n; i++) {
                                                                var a = oTable.fnAddData([
                                                                    '<td>' + result.recordSet[i].description + '</td>',
                                                                    '<td><div class="ac width-100"> <a href="javascript:" data-target="' + result.recordSet[i].target + '" onclick="delete_releted_topic(this)" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i></a> </div></td>'
                                                                ]);
                                                            }
                                                        } else {
                                                            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                                                        }
                                                    }
                                                });
                                            } catch (err) {
                                                notify(err, null, "error");
                                            }
                                        }

                                        function delete_releted_topic(me) {
                                            try {
                                                $.ajax({
                                                    url: "<?php echo base_url(); ?>general/delete_releted_topic",
                                                    type: "post",
                                                    data: {
                                                        topic_y: $(me).attr("data-target"),
                                                        topic_x: $("#related_list_topic_x").val()
                                                    },
                                                    success: function (data) {
                                                        result = isjson(data);
                                                        if (result) {
                                                            if ($.trim(result.status) == "success") {
                                                                oTable = $("#table_list_related_topic").DataTable();
                                                                oTable.row($(me).parent().parent().parent())
                                                                        .remove()
                                                                        .draw();
                                                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                                            } else {
                                                                notify("<?php echo $this->lang->line('jsfailend'); ?> : " + err, null, "error");
                                                            }
                                                        } else {
                                                            notify("<?php echo $this->lang->line('jsserverencountererror'); ?> : " + err, null, "error");
                                                        }
                                                    }
                                                });
                                            } catch (err) {
                                                $(me).button("reset");
                                                notify("<?php echo $this->lang->line('jsserverencountererror'); ?> : " + err, null, "error");
                                            }
                                        }

                                        function get_video_list(me) {
                                            var oTable = $("#table_list_video").dataTable();
                                            oTable.fnClearTable();
                                            if ($("#related_list_topic_video").val() == "") {
                                                notify("<?php echo $this->lang->line('dataincomplet'); ?>", null, "error");
                                                return 0;
                                            }

                                            try {
                                                $.ajax({
                                                    type: "POST",
                                                    url: "<?php echo base_url() ?>general/get_video_list",
                                                    data: {
                                                        topic: $("#related_list_topic_video").val()
                                                    },
                                                    success: function (data) {
                                                        result = isjson(data);
                                                        if (result) {
                                                            var n = result.recordSet.length;
                                                            for (i = 0; i < n; i++) {
                                                                var a = oTable.fnAddData([
                                                                    '<td>' + result.recordSet[i].titre + '</td>',
                                                                    '<td><div class="ac width-100"> <a href="javascript:" data-vname = "' + result.recordSet[i].vname + '" data-target="' + result.recordSet[i].id + '" onclick="delete_video(this)" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i></a> </div></td>'
                                                                ]);
                                                            }
                                                        } else {
                                                            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                                                        }
                                                    }
                                                });
                                            } catch (err) {
                                                notify(err, null, "error");
                                            }
                                        }


                                        function delete_video(me) {
                                            try {
                                                $.ajax({
                                                    url: "<?php echo base_url(); ?>general/ug_delete_video",
                                                    type: "post",
                                                    data: {
                                                        vname: $(me).attr("data-vname"),
                                                        target: $(me).attr("data-target")
                                                    },
                                                    success: function (data) {
                                                        result = isjson(data);
                                                        if (result) {
                                                            if ($.trim(result.status) == "success") {
                                                                oTable = $("#table_list_video").DataTable();
                                                                oTable.row($(me).parent().parent().parent())
                                                                        .remove()
                                                                        .draw();
                                                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                                            } else {
                                                                notify("<?php echo $this->lang->line('jsfailend'); ?> : " + err, null, "error");
                                                            }
                                                        } else {
                                                            notify("<?php echo $this->lang->line('jsserverencountererror'); ?> : " + err, null, "error");
                                                        }
                                                    }
                                                });
                                            } catch (err) {
                                                $(me).button("reset");
                                                notify("<?php echo $this->lang->line('jsserverencountererror'); ?> : " + err, null, "error");
                                            }
                                        }


                                        function save_new_video(me) {
                                            if($("#ug_video_title").val()=="" || $("#select_video").val()=="" || $("#ug_video_title").val()==""){
                                                notify("<?php echo $this->lang->line('dataincomplet'); ?>", null, "error");
                                                return 0;
                                            }

                                            try {
                                                $("#ug_video_topic_target").val($("#related_list_topic_video").val());
                                                var avatarForm = $("#ug_upload_movie_form");
                                                video_file = new FormData(avatarForm[0]);
                                                if (!!window.FormData) {
                                                     $(me).button("loading");
                                                    $.ajax({
                                                        url: "<?php echo base_url(); ?>general/save_new_video",
                                                        type: "post",
                                                        async: false,
                                                        data: video_file,
                                                        processData: false,
                                                        contentType: false,
                                                        success: function (data) {
                                                             $(me).button("reset");
                                                            result = isjson(data);
                                                            if (result && $.trim(result.status) == "success") {
                                                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                                                var oTable = $("#table_list_video").dataTable();
                                                                var a = oTable.fnAddData([
                                                                    '<td>' + $("#ug_video_title").val() + '</td>',
                                                                    '<td><div class="ac width-100"> - </div></td>'
                                                                ]);
                                                            } else {
                                                                notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                                                            }
                                                        }
                                                    });
                                                } else {
                                                    notify(lang.msg_browser_not_support, null, "warning");
                                                }
                                            } catch (err) {
                                             $(me).button("reset");
                                                notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                                            }
                                        }
                                        
                                        function get_ug_content(me){
                                            if ($("#get_ug_content").val() == "") {
                                                notify("<?php echo $this->lang->line('dataincomplet'); ?>", null, "error");
                                                return 0;
                                            }

                                            try {
                                                $.ajax({
                                                    type: "POST",
                                                    url: "<?php echo base_url() ?>general/get_ug_content",
                                                    data: {
                                                        topic: $("#list_topic_content").val()
                                                    },
                                                    success: function (data) {
                                                        result = isjson(data);
                                                        if (result) {
                                                            $("#ug_content_title").val(result.title);
                                                            set_wysiwyg_value("ug_topic_content",result.content);
                                                            $("#ug_content_title").attr("data-target", result.target);
                                                        } else {
                                                            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                                                        }
                                                    }
                                                });
                                            } catch (err) {
                                                notify(err, null, "error");
                                            }
                                        }
                                        
                                        function save_ug_content(me){
                                             if ($("#list_topic_content").val() =="" || $("#ug_content_title").val() == "") {
                                                notify("<?php echo $this->lang->line('dataincomplet'); ?>", null, "error");
                                                return 0;
                                            }

                                            try {
                                                $(me).button("loading");
                                                $.ajax({
                                                    type: "POST",
                                                    url: "<?php echo base_url() ?>general/save_ug_content",
                                                    data: {
                                                        target: $("#ug_content_title").attr("data-target"),
                                                        topic: $("#list_topic_content").val(),
                                                        content: $("#ug_topic_content").val(),
                                                        title: $("#ug_content_title").val()
                                                    },
                                                    success: function (data) {
                                                        $(me).button("reset");
                                                        result = isjson(data);
                                                        if (result && $.trim(result.status) == "success") {
                                                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                                    }}
                                                });
                                            } catch (err) {
                                                $(me).button("reset");
                                                notify(err, null, "error");
                                            }
                                        }

</script>