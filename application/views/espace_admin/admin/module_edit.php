<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gears"></i> 
            </span><?php echo "Module : " . $description ?></h3>
    </div>
    <div style="padding: 0; box-shadow: 0; " class="panel-body table-responsive">
        <!-- Table -->
        <table id="user_role_list" class="table table-hover">
            <thead>
            <th class="ac">#</th>
            <th><?php echo $this->lang->line('role'); ?></th>
            <th><?php echo $this->lang->line('type'); ?></th>

            <th class="ac"><?php echo $this->lang->line('action'); ?></th>
            </thead>
            <tbody>
                <?php
                if ($menuList) {
                    $type[1] = "-";
                    $type[2] = $this->lang->line('transaction');
                    $type[3] = $this->lang->line('report');
                    $type[4] = $this->lang->line('parameter');
                    $i = 1;
                    foreach ($menuList as $row) {
                        $chec = "";
                        if ($row->isEnabled) {
                            $chec = "checked='checked'";
                        }
                        ?>


                        <tr>
                            <td class="ac"><?php echo $i++; ?></td>
                            <td><?php echo $this->lang->line($row->menuCode); ?></td>
                            <td><?php echo ($row->typeMenu > 0) ? $type[$row->typeMenu] : "-"; ?></td>
                            <td class="ac">
                                <input data-on-text="<?php echo $this->lang->line('on'); ?>"  
                                       data-off-text=" <?php echo $this->lang->line('off'); ?>" 
                                       name="menu_switcher" type="checkbox" 
                                       data-wrapper-class="success"
                                       data-code ="<?php echo $row->menuId; ?>"
                                       data-size="mini" data-rel="switch"
                                       <?php echo $chec; ?> 
                                       onchange="modify_menu_state(this)"
                                       id="menu_<?php echo $row->menuId; ?>"
                                       />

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
    jQuery(document).ready(function ($) {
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
        $("[name='menu_switcher']").bootstrapSwitch();
    });

    function modify_menu_state(me){
         var newstate = $(me).bootstrapSwitch("state");
        
         
         confirmbox("ajax_menu_update_status("+ newstate +",'"+ $(me).attr("id") +"')");
         
       
        $(me).bootstrapSwitch("destroy");
        if (newstate){
            $(me).removeAttr("checked");
        }else{
            $(me).prop("checked","checked");
        }
        $(me).bootstrapSwitch();
       
    }
    
    function ajax_menu_update_status(state, meID){
         var code = $("#"+meID).attr("data-code");
         
         try {
                wait();
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url() ?>administration/menu_update_status",
                            data: {
                                state: state, 
                                menu: code
                                    },
                            success: function (data) {
                                result = isjson(data);
                                unwait();
                                if (result && result.status=="success") {
                                     var newstate = !$("#"+meID).bootstrapSwitch("state");
                                   $("#"+meID).bootstrapSwitch("destroy");
                                   
                                    if (newstate){
                                        $("#"+meID).prop("checked","checked");
                                     }else{
                                        $("#"+meID).removeAttr("checked");
                                    }
                                    
                                    $("#"+meID).bootstrapSwitch();
                                    notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        } else {
                            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                        }
                    }
                });
            } catch (err) {
                unwait();
            }
    }
    
   
</script>
