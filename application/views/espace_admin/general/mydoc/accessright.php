<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-key"></i> 
            </span><?php echo $this->lang->line('accessright')." : ~ / ".$path_title; ?></h3>
    </div>
    <div style="padding: 0; box-shadow: 0; " class="panel-body">
        <table id="ar_user_role_list" class="table table-hover">
            <thead>
            <th class="ac">#</th>
                <th><?php echo $this->lang->line('nompren'); ?></th>
                <th><?php echo $this->lang->line('groupe'); ?></th>
                <th><?php echo $this->lang->line('tel'); ?></th>
                <th><?php echo $this->lang->line('email'); ?></th>
                <th class="ac"><?php echo $this->lang->line('authorized'); ?></th>
            </thead>
            <tbody>
                <?php
                if ($rsUser) {
                    $i = 0;
                    foreach ($rsUser as $row) {
                        ?>
                        <tr>
                            <td class="ac"><?php echo ++$i; ?></td>
                            <td><?php echo $row->nomPren ?></td>
                            <td><?php echo $row->groupe ?></td>
                            <td><?php echo $row->tel ?></td>
                            <td><?php echo $row->email ?></td>
                            <td class="ac">
                                <input 
                                    <?php echo (is_null($row->isAuthorized)) ?"":"checked"; ?>
                                    data-on-text="<?php echo $this->lang->line('yes'); ?>"  
                                    data-off-text=" <?php echo $this->lang->line('no'); ?>" 
                                    name="switcher" 
                                    data-size="mini" data-rel="switch"
                                    data-wrapper-class="success"
                                    data-value="<?php echo $row->id; ?>"  
                                    type="checkbox" />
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
<script type="text/javascript">
                //jQuery(document).ready(function ($) {

                    var roleTable = $("#ar_user_role_list").dataTable({
                        "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
                        "iDisplayLength": 5,
                        "aLengthMenu": [5, 10, 15, 20, 25, 50, 75, 100, 200],
                        "sPaginationType": "full_numbers", "aoColumns": [
                            null,
                            null,
                            null,
                            null,
                            null,
                            {"bSortable": false}
                        ]
                    });

                    $("[name='switcher']").bootstrapSwitch();

                //});

                function selectAll(me) {
                    //alert(roleTable.);
                    if ($(me).is(":checked")) {
                        $("#ar_user_role_list tbody tr").each(function () {
                            $(this).find("td:eq(3) input:checkbox").prop("checked", true);
                        });
                    } else {
                        $("#ar_user_role_list tbody tr").each(function () {
                            $(this).find("td:eq(3) input:checkbox").prop("checked", false);
                        });
                    }

                }

                function showChecked_user(me) {
                    try {
                        if ($(me).is(":checked")) {
                            var oTable = $("#ar_user_role_list").DataTable();
                            oTable.page.len(1000).draw();
                            $(oTable.rows().nodes()).find(':checkbox').each(function () {
                                if (!$(this).is(':checked')) {
                                    $(this).parents('tr').attr("style", "display:none");
                                } else {
                                    $(this).parents('tr').attr("style", "");
                                }
                            });
                        } else {
                            var oTable = $("#ar_user_role_list").DataTable();

                            $(oTable.rows().nodes()).find(':checkbox').each(function () {
                                $(this).parents('tr').attr("style", "");
                            });
                            oTable.page.len(5).draw();
                        }
                    } catch (err) {

                    }
                }


                

                function conf_update_access_right() {
                    confirmbox("update_access_right()");
                }

                function update_access_right() {
                    try {
                        var rights = '{"rs":[', firstime = true;
                        var oTable = $("#ar_user_role_list").DataTable();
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
                                var target = $(this).attr("data-value");
                                rights += str + '{"target_user":"' + target + '"}';
                            }
                        });
                        rights += ']}';
                        if (!firstime) {
                            $.ajax({
                                type: "POST",
                                url: "<?php echo base_url() ?>general/update_access_right",
                                data: {
                                    targetFile: <?php echo $targetFile; ?>,
                                    rights: rights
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
                        } else {
                            notify("<?php echo $this->lang->line('jsrighrequired'); ?>", null, "warning");
                        }

                    } catch (err) {

                    }
                }


</script>
