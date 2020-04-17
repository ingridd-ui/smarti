<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-users"></i> 
            </span><?php echo $this->lang->line('user_group_edit'); ?></h3>
    </div>
    <div style="padding: 0; box-shadow: 0; " class="panel-body">


        <div class="form-group">
            <input 
                    title="<?php echo $this->lang->line('dbclktoedit'); ?>" 
                    placeholder="<?php echo $this->lang->line('designation'); ?>" 
                    class="validate[required, maxSize[32]] width-50" type="text" 
                    id="group_name" name="group_name">

        </div>
        <!-- Table -->
        <div class="table-responsive">
            <table id="user_role_list" class="table table-hover">
            <thead>
            <th><?php echo $this->lang->line('module'); ?></th>
            <th><?php echo $this->lang->line('role'); ?></th>
            <th><?php echo $this->lang->line('type'); ?></th>

            <th class="ac"><input onclick="selectAll(this)"  type="checkbox" /></th>
            </thead>
            <tbody>
                <?php
                if ($rightList) {
                    $type[1] = "-";
                    $type[2] = $this->lang->line('transaction');
                    $type[3] = $this->lang->line('report');
                    $type[4] = $this->lang->line('parameter');

                    foreach ($rightList as $row) {
                       
                        ?>


                        <tr>
                            <td><?php echo $this->lang->line($row->moduleCode); ?></td>
                            <td><?php echo $this->lang->line($row->menuCode); ?></td>
                            <td><?php echo ($row->typeMenu>0) ? $type[$row->typeMenu]:  "-"; ?></td>
                            <td class="ac"><input data-value="<?php echo $row->menuId; ?>"  type="checkbox" /></td>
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
<script type="text/javascript">

                    var roleTable = $("#user_role_list").dataTable({
                        "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
                        "iDisplayLength": 5,
                        "aLengthMenu": [5, 10, 15, 20, 25, 50, 75, 100, 200],
                        "sPaginationType": "full_numbers", "aoColumns": [
                            null,
                            null,
                            null,
                            {"bSortable": false}
                        ]
                    });



                    function selectAll(me) {
                        //alert(roleTable.);
                        if ($(me).is(":checked")) {
                            $("#user_role_list tbody tr").each(function () {
                                $(this).find("td:eq(3) input:checkbox").prop("checked", true);
                            });
                        } else {
                            $("#user_role_list tbody tr").each(function () {
                                $(this).find("td:eq(3) input:checkbox").prop("checked", false);
                            });
                        }

                    }

                    function showCheckedElement(me) {
                        try {
                            if ($(me).is(":checked")) {
                                var oTable = $("#user_role_list").DataTable();
                                oTable.page.len(1000).draw();
                                $(oTable.rows().nodes()).find(':checkbox').each(function () {
                                    if (!$(this).is(':checked')) {
                                        $(this).parents('tr').attr("style", "display:none");
                                    } else {
                                        $(this).parents('tr').attr("style", "");
                                    }
                                });
                            } else {
                                var oTable = $("#user_role_list").DataTable();

                                $(oTable.rows().nodes()).find(':checkbox').each(function () {
                                    $(this).parents('tr').attr("style", "");
                                });
                                oTable.page.len(5).draw();
                            }
                        } catch (err) {

                        }
                    }
                    
                    function confSaveUserGroupRight(){
                        confirmbox("saveUserGroupRight()");
                    }
                    
                    function saveUserGroupRight(){
                        try {
                         if ($("#group_name").validationEngine("validate")){   
                         var rights ='{"rs":[', firstime = true;
                         var oTable = $("#user_role_list").DataTable();
                         $(oTable.rows().nodes()).find(':checkbox').each(function () {
                             if ($(this).is(':checked')) {
                               var str ='';
                                if (firstime){
                                 firstime = false;
                                 str = ''
                                }else {
                                   firstime = false;
                                    str = ',' 
                                }
                                var menuId = $(this).attr("data-value");
                                rights += str + '{"code":"' + menuId + '"}';
                              }
                          });
                        rights += ']}';
                        if(!firstime){
                         wait("body");
                         $.ajax({
                                type: "POST",
                                url: "<?php echo base_url() ?>administration/savenew_userGroupRight",
                                data: {
                                    groupName: $("#group_name").val(),
                                    rights: rights
                                        },
                                success: function (data) {
                                    result = isjson(data);
                                    unwait();
                                    if (result && result.status=="success") {
                                        closepopupform();
                                        ajaxview('<?php echo base_url(); ?>administration/userGroup');
                                               
                                      
                                    } else {
                                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                                    }
                                }
                            });
                        }else{
                            notify("<?php echo $this->lang->line('jsrighrequired'); ?>",null,"warning");
                        }
                        }
                        
                        } catch (err) {
                            unwait();
                        }
                    }


</script>
