<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>administration/admin_home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('SYS-ADMIN'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('module'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('module'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('module_list'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>administration/modules')"> <i class="fa fa-refresh"></i> </div>
                <div  class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
                <div  class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <!-- Table -->
        <div style="padding-top:10px;" class="table-responsive">
            <table class="table table-hover" id="list_group">
            <thead>
                <tr>
                    <th class="ac">#</th>
                    <th>
                        <?php echo $this->lang->line('designation'); ?>
                    </th>
                    <th style="max-width: 200px;" class="ac">
                        <?php echo $this->lang->line('action'); ?>
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($rsModules) {
                    $i=0;
                    foreach ($rsModules as $row) {
                        $checked ="";
                        if ($row->displayInMenu){
                           $checked = 'checked="checked"';
                        }
                         
                        ?>
                        <tr>
                            <td class="ac"><?php echo ++$i; ?></td>
                            <td>
                                <?php echo $this->lang->line($row->code); ?>
                            </td>
                            <td class="ac">
                                <button class='btn btn-xs btn-primary' 
                                        title="<?php echo $this->lang->line('edit'); ?>" 
                                        data-code="<?php echo $row->id; ?>" 
                                        id="ed09-<?php echo $row->id;?>"
                                        onclick='edit_module(this)'> 
                                    <i class='fa fa-pencil'></i> 
                                </button>
                                
                                <input data-on-text="<?php echo $this->lang->line('on'); ?>"  
                                       data-off-text=" <?php echo $this->lang->line('off'); ?>" 
                                       name="switcher" type="checkbox" 
                                       data-wrapper-class="success"
                                       data-code ="<?php echo $row->id; ?>"
                                       data-size="mini" data-rel="switch"
                                       <?php echo $checked; ?> 
                                       onchange="modify_state(this)"
                                       id="rght09-<?php echo $row->id;?>"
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
    <div class="panel-footer ar">
    </div>
</div> <!-- Main content end -->

<script type="text/javascript">
    jQuery(document).ready(function ($) {

    });
    $("[name='switcher']").bootstrapSwitch();

    var oTable = $("#list_group").dataTable({
        "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language');
; ?>.js"},
        "iDisplayLength": 10,
        "aLengthMenu": [10, 25, 50, 100]
    });
    
    
    function edit_module(me){
        var code = $(me).attr("data-code");
        var desc = $(me).parents("tr").find("td:eq(1)").text();
        ajaxpopupform("<?php echo base_url(); ?>administration/module_edit",false,false,"lg","idModule=" + code + "&description="+ desc)
    }
    
    function delmodule(me){
        
        confirmbox("confDeleteUserGroup('"+ $(me).attr("id") +"')","<?php echo $this->lang->line('jsconfdeletemsg'); ?>");
    }
    
    function confDeleteUserGroup(meID){
        var code = $("#"+meID).attr("data-code");
        
        try {
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>administration/deleteUserGroup",
                data: {
                    code: code
                        },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result && result.status=="success") {
                        var oTable = $("#list_group").DataTable();
                        oTable.row( $("#"+meID).parent().parent() )
                                .remove()
                                .draw();
                        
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
    
    
    function modify_state(me){
         var newstate = $(me).bootstrapSwitch("state");
        
         
         confirmbox("ajax_update_status("+ newstate +",'"+ $(me).attr("id") +"')","<?php echo $this->lang->line('jsconfUpdateRightmsg'); ?>");
         
       
        $(me).bootstrapSwitch("destroy");
        if (newstate){
            $(me).removeAttr("checked");
        }else{
            $(me).prop("checked","checked");
        }
        $(me).bootstrapSwitch();
       
    }
    
    function ajax_update_status(state, meID){
         var code = $("#"+meID).attr("data-code");
         
         try {
                wait();
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url() ?>administration/module_update_status",
                            data: {
                                state: state, 
                                module: code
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

