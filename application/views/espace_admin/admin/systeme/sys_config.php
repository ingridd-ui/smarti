<link href="<?php echo base_url(); ?>assets/plugins/select2/select2.css" rel="stylesheet" type="text/css">
<script type="text/javascript" src="<?php echo base_url(); ?>assets/plugins/select2/select2.js"></script> 


<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>Administration/admin_home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('systeme'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('sys-conf'); ?></li>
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
                <i class="fa fa-puzzle-piece"></i> 
            </span><?php echo $this->lang->line('sys-conf'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>general/sys_config')" > <i class="fa fa-refresh"></i> </div>
                <div onclick=""  class="menu entypo-icon"> <i class="fa fa-gear"></i> </div>
                <div  data-redirect-link="<?php echo base_url(); ?>Anneescholaire/home" onclick="closewindow(this)" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
            </div>
    </div>
         <!-- Table -->
         <div class="table-responsive">
            <table class="table table-hover" id="list_account">
        <thead>
            <tr>
                <th class="ac">
                    #
                </th>
                <th>
                    <?php echo $this->lang->line('description'); ?>
                </th>
                <th>
                    <?php echo $this->lang->line('lastmod'); ?>
                </th>
                <th>
                    <?php echo $this->lang->line('modifiedby'); ?>
                </th>
                <th>
                    <?php echo $this->lang->line('value'); ?>
                </th>
                <th  class="ac">
                    <?php echo $this->lang->line('action'); ?>
                </th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 0;
            if ($setting) {
                foreach ($setting as $row) {
                    ?>
                    <tr>
                        <td class="ac">
                            <?php echo ++$i; ?>
                        </td>
                        <td>
                            <?php echo $this->lang->line($row->code); ?>
                        </td>
                        
                        <td>
                            <?php echo date("d/m/Y", strtotime($row->updatedOn)); ?>
                        </td>
                        <td>
                            <?php echo $row->user; ?>
                        </td>
                        <td>
                           
                            <?php echo $this->lang->line($row->value); ?>
                        </td>
                        <td class="ac">
                             <?php 
                                $listValue = explode(',', $row->available_value);
                                
                            ?>
                            <forselect data-currentvalue_text="<?php echo $this->lang->line($row->value); ?>" data-currentvalue="<?php echo $row->value; ?>" style="display:none;" id="editor_<?php echo $row->myid ?>">
                                <?php
                                    $isselected = "";
                                    foreach ($listValue as  $value) {
                                        if($value == $row->value){
                                            $isselected = "selected='selected'";
                                        } else {
                                            $isselected = "";
                                        }
                                        echo "<option $isselected value='$value'>".$this->lang->line($value);"</option>";                       
                                    }
                                ?>
                            </forselect>
                            <a title="<?php echo $this->lang->line('edit'); ?>" id="updatetor_<?php echo $row->myid ?>" data-target="<?php echo $row->myid ?>" onclick="edit_row(this)" class="btn btn-primary btn-xs"><i class="fa fa-pencil "></i></a>
                            <a title="<?php echo $this->lang->line('reset'); ?>" data-target="<?php echo $row->myid ?>" id="resetor_<?php echo $row->myid ?>" onclick="reset_default_value(this)" class="btn btn-warning btn-xs"><i class="fa fa-history "></i></a>
                        </td>

                    </tr>
                    <?php
                }
            }
            ?>
        </tbody>
    </table>
         </div>
    <div class="panel-footer ar">
  
    </div>
</div> 

</div><!-- Main content end -->

<script>
    function edit_row(me){
        if (!$("#current_editor").length) {
            var tr = $(me).parent().parent();
            var target = $(tr).find("td:eq(4)");
            var editor = "#editor_"+ $(me).attr("data-target");
            $(target).empty();
            $(target).append("<select class='width-100' id='current_editor'>"+ $(editor).html() +"</select>");
             $("#current_editor").select2();
             clear_select2error();
             
              $(me).attr("title", "<?php echo $this->lang->line("save"); ?>");
             $(me).find("i").attr("class", "fa fa-save");
             $(me).attr("onclick","update_value(this)");
             
             var canceller = "#resetor_" + $(me).attr("data-target");
             
             $(canceller).attr("onclick", "cancel_edit(this)");
             $(canceller).find("i").attr("class", "fa fa-times");
             $(canceller).attr("title", "<?php echo $this->lang->line("cancel"); ?>");
             //$(canceller).removeClass("bth-warning");
             //$(canceller).addClass("bth-default");
             
        }else{
             notify("<?php echo $this->lang->line('jseditnotallowed'); ?>", null, "warning");
        }
    }
    
    function update_value(me){
        var id = $(me).attr("data-target");
        confirmbox("ajax_update_setting("+ id +")");
    }
    
    function ajax_update_setting(target){
       
         try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>general/update_setting",
                data: {
                    targetcode: target,
                    value: $("#current_editor").val()
                },
                success: function (data) {
                    result = isjson(data);
                    if (result && result.status == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        $( "#editor_"+ target).attr("data-currentvalue", $("#current_editor").val());
                        $( "#editor_"+ target).attr("data-currentvalue_text", $("#current_editor option:selected").text());
                        var txt = $("#current_editor option:selected").text();
                        var me = "#resetor_" + target;
                        
                        var tr = $(me).parent().parent();
                        var targetOb = $(tr).find("td:eq(4)");
                        $(targetOb).empty();
                        $(targetOb).text(txt);
                        
                        $(me).attr("title", "<?php echo $this->lang->line("reset"); ?>");
                        $(me).find("i").attr("class", "fa fa-history");
                        $(me).attr("onclick","reset_default_value(this)");

                        var upd = "#updatetor_" + target;

                        $(upd).attr("onclick", "edit_row(this)");
                        $(upd).find("i").attr("class", "fa fa-pencil");
                        $(upd).attr("title", "<?php echo $this->lang->line("edit"); ?>");
                        
                        
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {

        }

    }
    
    function cancel_edit(me){
        var tr = $(me).parent().parent();
        var target = $(tr).find("td:eq(4)");
        var editor = "#editor_"+ $(me).attr("data-target");
        $(target).empty(); 
        $(target).text($(editor).attr("data-currentvalue_text"));
       
        $(me).attr("title", "<?php echo $this->lang->line("reset"); ?>");
        $(me).find("i").attr("class", "fa fa-history");
        $(me).attr("onclick","reset_default_value(this)");

        var canceller = "#updatetor_" + $(me).attr("data-target");

        $(canceller).attr("onclick", "edit_row(this)");
        $(canceller).find("i").attr("class", "fa fa-pencil");
        $(canceller).attr("title", "<?php echo $this->lang->line("edit"); ?>");
    }
    
    function reset_default_value(me){
        var id = $(me).attr("data-target");
        confirmbox("conf_reset_value("+ id +")");
    }
    
     function conf_reset_value(target){
       try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>general/reset_setting",
                data: {
                    targetcode: target
                },
                success: function (data) {
                    result = isjson(data);
                    if (result && result.status == "success") {
                         notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                         var me = "#resetor_" + target;
                        
                        var tr = $(me).parent().parent();
                        var targetOb = $(tr).find("td:eq(4)");
                        var editor = "#editor_"+ $(me).attr("data-target");
                        $(targetOb).empty();
                        $(targetOb).append("<select class='width-100' id='current_editor'>"+ $(editor).html() +"</select>");
                        
                        $("#current_editor").val(result.resetvalue);
                        
                        var txt = $("#current_editor option:selected").text();
                        
                        $(targetOb).empty();
                        $(targetOb).text(txt);
                        
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            alert(err);
        }
    }
    
</script>


