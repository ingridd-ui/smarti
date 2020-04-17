<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-trash-o"></i> 
            </span><?php echo $view_title; ?></h3>
        <div class="vd_panel-menu">
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>
    <div style="padding: 0; box-shadow: 0; " class="panel-body">

        <!-- Table -->
        <table id="trash_list" class="table" data-target="<?php echo $target; ?>">
            <thead>
            <th><?php echo $this->lang->line('createdOn'); ?></th>
            <th><?php echo $this->lang->line('description'); ?></th>
            <th class="ac"><input onclick="selectAll(this)"  type="checkbox" /></th>
            </thead>
            <tbody>
                <?php
                if ($dataset) {

                    foreach ($dataset as $row) {
                        ?>


                        <tr>
                            <td><?php echo $row->tDateCreate; ?></td>
                            <td><?php echo $row->tDescription; ?></td>
                            <td class="ac"><input data-value="<?php echo $row->tID; ?>"  type="checkbox" /></td>
                        </tr>
                        <?php
                    }
                }
                ?>
            </tbody>
        </table>

    </div>

</div>
<link href="<?php echo base_url(); ?>assets/plugins/validator/validationEngine.css" rel="stylesheet" type="text/css">
<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/validator/lang/<?php echo $this->session->userdata('language'); ?>.js"></script> 
<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/validator/validationEngine.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/dataTables/jquery.dataTables.min.js"></script>

<script type="text/javascript">

                var roleTable = $("#trash_list").dataTable({
                    "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
                    "iDisplayLength": 5,
                    "aLengthMenu": [5, 10, 15, 20, 25, 50, 75, 100, 200],
                    "sPaginationType": "full_numbers", "aoColumns": [
                        null,
                        null,
                        {"bSortable": false}
                    ]
                });



                function selectAll(me) {
                    //alert(roleTable.);
                    if ($(me).is(":checked")) {
                        $("#trash_list tbody tr").each(function () {
                            $(this).find("td:eq(2) input:checkbox").prop("checked", true);
                        });
                    } else {
                        $("#trash_list tbody tr").each(function () {
                            $(this).find("td:eq(2) input:checkbox").prop("checked", false);
                        });
                    }

                }

                function showCheckedElement(me) {
                    try {
                        if ($(me).is(":checked")) {
                            var oTable = $("#trash_list").DataTable();
                            oTable.page.len(1000).draw();
                            $(oTable.rows().nodes()).find(':checkbox').each(function () {
                                if (!$(this).is(':checked')) {
                                    $(this).parents('tr').attr("style", "display:none");
                                } else {
                                    $(this).parents('tr').attr("style", "");
                                }
                            });
                        } else {
                            var oTable = $("#trash_list").DataTable();

                            $(oTable.rows().nodes()).find(':checkbox').each(function () {
                                $(this).parents('tr').attr("style", "");
                            });
                            oTable.page.len(5).draw();
                        }
                    } catch (err) {

                    }
                }

                function confTrashAction(action) {
                    confirmbox("executeAction('" + action + "')");
                }

                function executeAction(action) {
                    try {
                        var rows = '{"rs":[', firstime = true;
                        var oTable = $("#trash_list").DataTable();
                        $(oTable.rows().nodes()).find(':checkbox').each(function () {
                            if ($(this).is(':checked')) {
                                var str = '';
                                if (firstime) {
                                    firstime = false;
                                    str = ''
                                } else {
                                    firstime = false;
                                    str = ','
                                }
                                var code = $(this).attr("data-value");
                                rows += str + '{"code":"' + code + '"}';
                            }
                        });
                        rows += ']}';
                        if (!firstime) {
                            $.ajax({
                                type: "POST",
                                url: "<?php echo base_url() ?>trash/trash_execute",
                                data: {
                                    target: $("#trash_list").attr("data-target"),
                                    rows: rows,
                                    action: action
                                },
                                success: function (data) {
                                    result = isjson(data);
                                    closepopupform();
                                    if (result) {
                                        if ($.trim(result.status) == "success") {
                                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                        } else
                                        if (result.nFail > 0) {
                                            notify("<?php echo $this->lang->line('jsnotallsuccess'); ?>", null, "warning");
                                        }
                                    } else {
                                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                                    }
                                }
                            });
                        } else {
                            notify("<?php echo $this->lang->line('jselementrequired'); ?>", null, "warning");
                        }
                    } catch (err) {

                    }
                }


</script>
