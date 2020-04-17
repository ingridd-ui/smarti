<style>
    .tab-pane{
        padding-top: 15px !important;
    }

    .form-actions{
        background: #E5E5E5;
        margin: -10px;
    }

    #option_panel .form-wizard .nav > li > a {
        padding: 7px;
    }



</style>
<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:"><span class="fa fa-home"></span> <?php echo $this->lang->line('home'); ?></a> </li>
            <li><a href="javascript:"><?php echo $this->lang->line('SYS-ADMIN'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('conf_report'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('conf_report'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
           <h3 class="panel-title"><i class="fa fa-wrench"></i> <?php echo $this->lang->line('setting'); ?></h3>
            <div class="vd_panel-menu">
                <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
            </div>
        </div>
        <div class="panel-body" style="display: block; padding: 10px 0 0;">
            <div class="tab-content mgbt-xs-20">
                <div id="tab_data" class="tab-pane active">

                    <form class="form-horizontal">
                        <div class="row">
                            <div class="col-xs-12 col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("option"); ?></label>
                                    <div class="col-sm-7 controls">
                                        <select onchange="filter_rpt_file(this)" id="type_rpt" class="width-100" placeholder="<?php echo $this->lang->line("option"); ?>">
                                            <option></option>
                                            <option value="in"><?php echo $this->lang->line("in_rpt"); ?></option>
                                            <option value="ex"><?php echo $this->lang->line("ex_rpt"); ?></option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("header"); ?></label>
                                    <div class="col-sm-7 controls">
                                        <select id="header_files" class="width-85" placeholder="<?php echo $this->lang->line("header"); ?>">
                                            <option></option>
                                            <?php 
                                                if($rpt_file){
                                                    $i =1;
                                                    foreach ($rpt_file as $file){
                                                        $fname = basename($file);
                                                        if(strpos($fname,"header")){
                                            ?>
                                            <option class="hide" data-type="<?php echo (strpos($fname,"in")!==FALSE) ? 'in':'ex'; ?>" value="<?php echo $fname; ?>"><?php echo $this->lang->line("header")." ".$i++; ?></option>
                                            <?php
                                                        }
                                                    }
                                                }
                                            ?>
                                        </select>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-danger btn-sm dropdown-toggle" data-toggle="dropdown">
                                                <span class="caret"></span>
                                                <span class="sr-only"></span>
                                            </button>
                                            <ul class="dropdown-menu" role="menu">
                                                <li><a data-type="header" onclick="rpt_import_file(this)" href="javascript:"><?php echo $this->lang->line("add"); ?></a></li>
                                                <li><a href="javascript:" onclick="conf_delete_rpt_file('header_files')"><?php echo $this->lang->line("delete"); ?></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("footer"); ?></label>
                                    <div class="col-sm-7 controls">
                                        <select id="footer_files" class="width-85" placeholder="<?php echo $this->lang->line("footer"); ?>">
                                            <option></option>
                                            <option class="hide" data-type="in" value="temp_no_page"><?php echo $this->lang->line("footer")." 001"; ?></option>
                                            <option class="hide" data-type="ex" value="temp_no_page"><?php echo $this->lang->line("footer")." 002"; ?></option>
                                            <?php 
                                                if($rpt_file){
                                                    $i =1;
                                                    foreach ($rpt_file as $file){
                                                        $fname = basename($file);
                                                        if(strpos($fname,"footer")){
                                            ?>
                                            <option class="hide" data-type="<?php echo (strpos($fname,"in")!==FALSE) ? 'in':'ex'; ?>" value="<?php echo $fname; ?>"><?php echo $this->lang->line("footer")." ".$i++; ?></option>
                                            <?php
                                                        }
                                                    }
                                                }
                                            ?>
                                        </select>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-danger btn-sm dropdown-toggle" data-toggle="dropdown">
                                                <span class="caret"></span>
                                                <span class="sr-only"></span>
                                            </button>
                                            <ul class="dropdown-menu" role="menu">
                                                <li><a data-type="header" onclick="rpt_import_file(this)" href="javascript:"><?php echo $this->lang->line("add"); ?></a></li>
                                                <li><a href="javascript:" onclick="conf_delete_rpt_file('footer_files')"><?php echo $this->lang->line("delete"); ?></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("ex_rpt_border"); ?></label>
                                    <div class="col-sm-7 controls">
                                        <select id="ex_rpt_border" class="width-85" placeholder="<?php echo $this->lang->line("ex_rpt_border"); ?>">
                                            <option></option>
                                            <?php 
                                                if($rpt_file){
                                                    $i =1;
                                                    foreach ($rpt_file as $file){
                                                        $fname = basename($file);
                                                        if(strpos($fname,"border")){
                                            ?>
                                            <option value="<?php echo $fname; ?>"><?php echo $this->lang->line("border")." ".$i++; ?></option>
                                            <?php
                                                        }
                                                    }
                                                }
                                            ?>
                                        </select>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-danger btn-sm dropdown-toggle" data-toggle="dropdown">
                                                <span class="caret"></span>
                                                <span class="sr-only"></span>
                                            </button>
                                            <ul class="dropdown-menu" role="menu">
                                                <li><a data-type="header" onclick="rpt_import_file(this)" href="javascript:"><?php echo $this->lang->line("add"); ?></a></li>
                                                <li><a href="javascript:" onclick="conf_delete_rpt_file('ex_rpt_border')"><?php echo $this->lang->line("delete"); ?></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-12 col-md-6">
                                <div class="alert alert-info">
                                        <strong>Configuration !!!</strong> l'image doit avoir exactement 810px comme longueur peu importe la hauteur.
                                      </div>
                                  </div>
                        </div>
                    </form>
                </div>
                <!--div id="tab_data_template" class="tab-pane">
                    
                </div>
                <div id="tab_data_advance" class="tab-pane">
                    
                </div-->
            </div>
            <div class="panel-footer ar">
                <button onclick="conf_save_rpt_setting(this)" type="button" class="btn btn-primary"><i class="fa fa-save"></i> <?php echo $this->lang->line("save"); ?></button>
                <button onclick="preview_rpt(this)" type="button" class="btn btn-info"><i class="fa fa-eye"></i> <?php echo $this->lang->line("preview"); ?></button>
            </div>  
        </div>
    </div>

    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
           <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-eye"></i> 
                </span><?php echo $this->lang->line('preview'); ?>
            </h3>
        </div>
        <div id="report_engine_displayer" class="width-100 ks-rpt-contenair">

        </div>
    </div>

    <div class="panel-footer ar"></div>
</div> <!-- Main content end -->
<koriss class="hide" id="koriss_rpt_set_import_file">
    <!--
    <div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
        <div style="margin-bottom: 10px;" class="panel-heading vd_bg-grey">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-bar-chart-o"></i> 
                </span><?php echo $this->lang->line('conf_report'); ?></h3>

        </div>
        <input  style="display: none" class="avatar-input" accept="image/*" id="_avatar_import_rpt_file" name="avatar_file" type="file">
           
            <div class="row">
              <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <div class="col-sm-10 controls">
                        <select placeholder="<?php echo $this->lang->line('option'); ?>" class="width-100" id="new_rpt_file_option" name="new_rpt_file_option">   
                            <option value="in_rpt_header"><?php echo $this->lang->line("in_rpt_header"); ?></option>
                            <option value="ex_rpt_header"><?php echo $this->lang->line("ex_rpt_header"); ?></option>
                            <option value="ex_rpt_footer"><?php echo $this->lang->line("ex_rpt_footer"); ?></option>
                            <option value="ex_rpt_border"><?php echo $this->lang->line("ex_rpt_border"); ?></option>
                        </select>
                    </div>
                    <div class="col-sm-1 controls">
                        <button title="<?php echo $this->lang->line('selectfile'); ?>" id="btn_import_select_rpt_file" onclick="import_select_rpt_file(this)" type="button" class="btn btn-sm btn-primary"><i class="fa fa-link"></i></button>
                    </div>
                </div>
              </div>
            </div>
    </div>
    -->
</koriss>

<script type="text/javascript">
    
    $(document).ready(function () {
        $("#header_files, #footer_files, #ex_rpt_border, #type_rpt").select2({allowClear:true});
    });
    
    function rpt_import_file() {
        var footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true"><?php echo $this->lang->line('close') ?></button> <button class="btn btn-primary" type="button" title="<?php echo $this->lang->line('search'); ?>" onclick="conf_save_new_rpt_file(this)"> <i class="fa fa-save"></i> <?php echo $this->lang->line('save'); ?></button>',
                content = '<form id="_rpt_form_imoprtfile" class="avatar-form" enctype="multipart/form-data" method="post">' + $("#koriss_rpt_set_import_file").html() + '</form>';
        content = content.replace("<!--", "").replace("-->", "");
        popupform(content, false, footer);
        $("#new_rpt_file_option").select2();
    }

    function import_select_rpt_file(me) {
        $("#_avatar_import_rpt_file").trigger("click");
    }
    
    function conf_save_new_rpt_file(){
        if($("#_avatar_import_rpt_file").val()==""){
            notify("<?php echo $this->lang->line('select_file'); ?>", null, "error");
            return 0;
        }
        confirmbox("save_new_rpt_file()");
    }
    
    function save_new_rpt_file(){
        var avatarForm = $("#_rpt_form_imoprtfile");
        ajax_data = new FormData(avatarForm[0]);
        try {
            if (!!window.FormData) {
                $.ajax({
                    url: "<?php echo base_url(); ?>generalite/rpt_setting_upload_file",
                    type: "post",
                    async: false,
                    data: ajax_data,
                    processData: false,
                    contentType: false,
                    success: function (data) {
                        result = isjson(data);
                        closepopupform();
                        switch($.trim(result.status)){
                            case "success":
                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                ajaxview("<?php echo base_url(); ?>generalite/config_report");
                                break;
                            default:
                                notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                        }
                    }
                }); 
                closepopupform();
            }
        } catch (err) {

        } 
    }
    
    function filter_rpt_file(me){
        $("#header_files option, #footer_files option, #ex_rpt_border option").each(function(){
            if($(this).attr("data-type") == $(me).val()){
                $(this).removeClass("hide");
            }else{
                $(this).addClass("hide");
            }
        });
    }
    
    function preview_rpt(){
        try {                                  
            $.ajax({
                type: "POST",
                url: "<?php echo base_url();?>generalite/preview_rpt",
                data: {
                    option : $("#type_rpt").val(),
                    header : $("#header_files").val(),
                    footer : $("#footer_files").val(),
                    border : $("#ex_rpt_border").val()

                },
                success: function (data) {
                    result = isjson(data);
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            $("#report_engine_displayer").empty().append(result.rpt);
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            alert(err);
        }
    }
    
    function conf_save_rpt_setting(){
        if($("#type_rpt").val() !==''){
            confirmbox('save_rpt_setting()');
        }else{
            notify("<?php echo $this->lang->line('select_option'); ?>", null, "warning");
        }
    }
    
    function save_rpt_setting(){
        try {                                  
            $.ajax({
                type: "POST",
                url: "<?php echo base_url();?>generalite/save_rpt_setting",
                data: {
                    option : $("#type_rpt").val(),
                    header : $("#header_files").val(),
                    footer : $("#footer_files").val(),
                    border : $("#ex_rpt_border").val()
                },
                success: function (data) {
                    switch($.trim(result.status)){
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            break;
                        default:
                            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            alert(err);
        }
    }
    
    function conf_delete_rpt_file(opt){
        if($("#"+opt).val() !=='' && $("#"+opt).val() !=='temp_no_page'){
            confirmbox('delete_rpt_file("'+ opt +'")');
        }else{
            notify("<?php echo $this->lang->line('select_file'); ?>", null, "warning");
        }
    }
    
    function delete_rpt_file(me){
        me = '#' + me;
        try {                                  
            $.ajax({
                type: "POST",
                url: "<?php echo base_url();?>generalite/delete_rpt_file",
                data: {
                    rpt_file : $(me).val()
                },
                success: function (data) {
                    result = isjson(data);
                    switch($.trim(result.status)){
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview("<?php echo base_url(); ?>generalite/config_report");
                            break;
                        default:
                            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            alert(err);
        }
    }




</script>

