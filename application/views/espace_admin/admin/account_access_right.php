<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-user"></i> 
            </span><?php echo $this->lang->line('useraccount'); ?> <i class="fa fa-play"></i> <?php echo $userName; ?> </h3>
    </div>
    <div style="padding: 0; box-shadow: 0; " class="panel-body table-responsive">
        <table data-userId="<?php echo $userID; ?>" id="user_accees_comp_list" class="table table-hover">
            <thead>
            <th class="ac">#</th>
            <th><?php echo $this->lang->line('name'); ?></th>
            <th><?php echo $this->lang->line('numreg'); ?></th>
            <th><?php echo $this->lang->line('usergroup'); ?></th>
            <th class="ac"><?php echo $this->lang->line('action'); ?></th>
            </thead>
            <tbody>
                <?php
                $i = 0;
                if ($rsCompagnie) {
                    foreach ($rsCompagnie as $row) {
                        ?>
                        <tr>
                            <td class="ac"><?php echo ++$i; ?></td>
                            <td><?php echo $row->nom; ?></td>
                            <td><?php echo $row->numReg; ?></td>
                            <td><?php echo $row->groupAccess; ?></td>
                            <td class="ac">
                                <button data-compID="<?php echo $row->idInstitution; ?>" id="useracccomp_<?php echo $row->idInstitution; ?>" onclick="conf_delete_comp_access(this)" title="<?php echo $this->lang->line("removeaccessright"); ?>" class="btn btn-xs btn-danger" type="button"> <i class="fa fa-times"></i> </button>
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
<koriss class="hide" id="koriss_grp_list">
    <?php
     $rsGroup->getSelectOption("description");
    ?>
</koriss>

<script type="text/javascript">
        var totalRow = "<?php echo $i;?>";
                            $(document).ready(function () {
                                $("#usergroup").select2();
                                clear_select2error();
                                
                                var oTable = $("#user_accees_comp_list").dataTable({
                                    "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                echo $this->session->userdata('language');
                ;
                ?>.js"},
                                    "iDisplayLength": 10,
                                    "aLengthMenu": [10, 25, 50, 100]
                                });
                            });


                            function conf_delete_comp_access(me) {
                                confirmbox("delete_comp_user_access('" + $(me).attr("id") + "')");
                            }

                            function delete_comp_user_access(btn) {

                                $.ajax({
                                    type: "POST",
                                    data: {
                                        userID: '<?php echo $userID; ?>',
                                        compID: $("#" + btn).attr("data-compID")
                                    },
                                    url: "<?php echo base_url() . 'administration/delete_comp_user_access'; ?>",
                                    success: function (data) {
                                        result = isjson(data);
                                        if (result && $.trim(result.status) == "success") {
                                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                            var oTable = $("#user_accees_comp_list").DataTable();
                                            oTable.row($("#" + btn).parents("tr"))
                                                    .remove()
                                                    .draw();
                                            totalRow--;
                                            reordertable("user_accees_comp_list");

                                        } else {
                                            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                                        }
                                    }
                                });
                            }
                            
                            function insert_new_row(me){
                                $(me).button("loading");
                                wait();
                                $.ajax({
                                    type: "POST",
                                    data: {
                                        userID: '<?php echo $userID; ?>'
                                    },
                                    url: "<?php echo base_url() . 'administration/get_unthorized_company'; ?>",
                                    success: function (data) {
                                        unwait();
                                        result = isjson(data);
                                        if (result && $.trim(result.status) == "success") {
                                            n = result.records.length;
                                            option ='';
                                            for(i=0; i<n; i++){
                                                option += '<option data-numreg="'+ result.records[i].numReg +'" value="'+ result.records[i].idInstitution +'">'+ result.records[i].nom  +'</option>'
                                            }
                                            var oTable = $("#user_accees_comp_list").DataTable();
                                            
                                            oTable.row.add([
                                                               '<td><div class="ac width-100">' + (totalRow*1 +1) +'</div></td>',
                                                               '<td><select onchange="display_numreg(this)" class="width-100" id="list_company"><option value=""></option>' + option +'</option></select></td>',
                                                               '<td><input type="text" disabled id="nr_numreg"/></td>',
                                                               '<td><select id="list_usergrp"  class="width-100"><option value=""></option>' + $("#koriss_grp_list").html() +'</select></td>',
                                                               '<td class="ac"><div class="ac width-100"> \n\
                                                                   <button class="btn btn-xs btn-primary" \n\
                                                                           onclick="conf_adding_access_right(this)"> \n\
                                                                       <i class="fa fa-check"></i>  \n\
                                                                   </button> \n\
                                                                   <button class="btn btn-xs btn-warning" data-code ="'+ result.code +'"  \n\
                                                                           onclick="cancel_adding(this)"> \n\
                                                                       <i class="fa fa-times"></i> \n\
                                                                   </button> \n\
                                                               </div></td>'
                                             ]).draw();
                                             $("#user_accees_comp_list select").select2();

                                        } else {
                                            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                                        }
                                    }
                                });
                            }
                            
                            function display_numreg(me){
                                $("#nr_numreg").val($("#list_company option:selected").attr("data-numreg"));
                            }
                            
                            function cancel_adding(me){
                                var oTable = $("#user_accees_comp_list").DataTable();
                                oTable.row($(me).parents("tr"))
                                                    .remove()
                                                    .draw();
                                $("#btn_new_ar_").button("reset");
                            }
                            
                            function conf_adding_access_right(){
                                if($("#list_company").val() !=="" && $("#list_usergrp").val() !==""){
                                    confirmbox("ajax_adding_access_right()");
                                }else{
                                    notify("<?php echo $this->lang->line('pleaseselectcompandusergrp'); ?>", null, "error");
                                }
                            }
                            
                            function ajax_adding_access_right(){
                                wait();
                                var gprID = $("#list_usergrp").val(), insID = $("#list_company").val(); 
                                $.ajax({
                                    type: "POST",
                                    data: {
                                        idUser: '<?php echo $userID; ?>',
                                        idInstitution: insID,
                                        idGroup: gprID
                                    },
                                    url: "<?php echo base_url() . 'administration/save_user_access_right'; ?>",
                                    success: function (data) {
                                        unwait();
                                        result = isjson(data);
                                        if (result && $.trim(result.status) == "success") {
                                            $("#btn_new_ar_").button("reset");
                                            var tr = $("#list_company").parents("tr"), 
                                                    compName = $("#list_company option:selected").text(),
                                                    grp = $("#list_usergrp option:selected").text(),
                                                    numReg = $("#list_company option:selected").attr("data-numreg"),
                                                    btn = '<div class="ac width-100"><button data-compID="'+ insID +'" id="useracccomp_'+ insID +'" onclick="conf_delete_comp_access(this)" class="btn btn-xs btn-danger" type="button"> <i class="fa fa-times"></i> </button></div>';
                                            tr.find("td:eq(1)").empty().text(compName);
                                            tr.find("td:eq(2)").empty().text(numReg);
                                            tr.find("td:eq(3)").empty().text(grp);
                                            tr.find("td:eq(4)").empty().html(btn);
                                            totalRow++;
                                        } else {
                                            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                                        }
                                    }
                                });
                            }
</script>
