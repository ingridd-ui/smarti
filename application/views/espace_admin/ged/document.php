<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('home'); ?></a> </li>
            <li class="active"><span class="fa fa-file-archive-o"></span>  <?php echo $this->lang->line('managedoc'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('managedoc'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div style="margin-bottom: 20px;" class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-folder-open"></i> 
                </span><?php echo $this->lang->line('mydocuments'); ?><span data-target="<?php echo $target_code; ?>" id="current_folder"><a href="javascript:" data-target="0" onclick="confirm_open_folder(this)"> : ~  </a>/ <?php echo $path; ?></span></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>ged/index')" > <i class="fa fa-refresh"></i> </div>
                <div onclick="mydoc_search_file()" class="menu entypo-icon"> <i class="fa fa-search"></i> </div>
                <div class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
            </div>
        </div>

        <ul class="nav nav-tabs">
            <li class="active"><a data-toggle="tab" href="#tab_personnalfile"><?php echo $this->lang->line('personnalfile'); ?></a></li>
            <li class=""><a data-toggle="tab" href="#tab_list_repertoirepublic"><?php echo $this->lang->line('repertoirepublic'); ?></a></li>
            <li class=""><a data-toggle="tab" href="#tab_list_sharedfile"><?php echo $this->lang->line('sharedfile'); ?></a></li>
        </ul>              
        <div class="tab-content mgbt-xs-20">
            <div id="tab_personnalfile" class="tab-pane active">
                <div class="width-100 text-left koriss-btn-action">
                    <button onclick="mydoc_new_folder_form()" class="btn btn-primary"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('newfolder'); ?></button>
                    <button onclick="mydoc_import_file()" class="btn btn-primary"> <i class="fa fa-upload"></i> <?php echo $this->lang->line('importfile'); ?></button>
                </div>
                <table data-totalRow ="0" class="table table-hover" id="doc_list_personnalfile">
                    <thead>
                        <tr>
                            <th class="ac">
                                #
                            </th>
                            <th>
                                <?php echo $this->lang->line('filename'); ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('filetype'); ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('filesize'); ?>
                            </th>
                            <th class="ac">
                                <?php echo $this->lang->line('createdate'); ?>
                            </th>
                            <th class="ac">
                                <?php echo $this->lang->line('action'); ?>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        if ($rsFile) {
                            $img_ex = array('jpeg', 'jpg', 'tif', 'gif', 'bmp', 'png');
                            foreach ($rsFile as $row) {
                                $fct = 'mesdoc_alert_previews_impossible()';
                                $ex = strtolower(pathinfo($row->generatedName, PATHINFO_EXTENSION));
                                if ($ex == 'pdf') {
                                    $fct = 'mesdoc_displays_file_pdf(this,' . $owner . ')';
                                } elseif (in_array($ex, $img_ex)) {
                                    $fct = 'mesdoc_displays_file_img(this,' . $owner . ')';
                                }
                                // if ($row->isArchieved == 0) {
                                ?>
                                <tr>
                                    <td class="ac"><?php echo ++$i; ?></td>
                                    <td><i class=" <?php echo gl_get_file_icon_class($row->generatedName) ?>"></i> <?php echo $row->fileName; ?></td>
                                    <td><?php echo gl_get_file_type($row->generatedName) ?></td>
                                    <td><?php echo $row->size; ?></td>
                                    <td class="ac"><?php echo gl_format_date($row->createdOn); ?></td>
                                    <td class="menu-action ac">
                                        <a class="btn menu-icon vd_bd-blue vd_blue" href="javascript:" data-fname="<?php echo $row->generatedName ?>" onclick="<?php echo $fct; ?>" title="<?php echo $this->lang->line('apercu'); ?>"> <i class="fa fa-eye"></i> </a> 
                                        <a class="btn menu-icon vd_bd-green vd_green" href="<?php echo base_url() . "ged/download_file/" . $row->createdBy . "_" . $row->id . "/" . $row->generatedName; ?>" title="<?php echo $this->lang->line('download'); ?>"> <i class="fa fa-download"></i> </a> 
                                        <a class="btn menu-icon vd_bd-yellow vd_yellow" data-target="<?php echo $row->id; ?>" id="archievefile_<?php echo $row->id; ?>" onclick="archive_select_emplacemet(this)" title="<?php echo $this->lang->line('toarchive'); ?>"> <i class="fa fa-archive"></i> </a> 
                                        <a class="btn menu-icon vd_bd-blue vd_blue" data-fileName="<?php echo $row->fileName; ?>" data-target="<?php echo $row->id; ?>" onclick="edit_file_access_right(this)" title="<?php echo $this->lang->line('accessright'); ?>"> <i class="fa fa-key"></i> </a> 
                                        <a class="btn menu-icon vd_bd-grey vd_grey" data-type="file" data-target="<?php echo $row->id; ?>" id="delocatefile_<?php echo $row->id; ?>" onclick="delocation(this)" title="<?php echo $this->lang->line('delocate'); ?>"> <i class="fa fa-cut"></i> </a>
                                        <a class="btn menu-icon vd_bd-red vd_red" data-target="<?php echo $row->id; ?>" data-targetFile="<?php echo $row->generatedName; ?>" id="deletefile_<?php echo $row->id; ?>" onclick="conf_delete_file(this)" title="<?php echo $this->lang->line('delete'); ?>"> <i class="fa fa-trash-o"></i> </a>
                                    </td>
                                </tr>
                                <?php
                                //}
                            }
                        }
                        ?>
                        <?php
                        if ($rsFolder) {
                            foreach ($rsFolder as $row) {
                                ?>
                                <tr>
                                    <td class="ac"><?php echo ++$i; ?></td>
                                    <td><i class="fc-blue fa fa-folder"></i> <?php echo $row->folderName; ?></td>
                                    <td><?php echo $this->lang->line('folder'); ?></td>
                                    <td> -- </td>
                                    <td class="ac"><?php echo gl_format_date($row->createdOn); ?></td>
                                    <td class="menu-action ac">
                                        <a class="btn menu-icon vd_bd-blue vd_blue disabled" href="javascript:" title="<?php echo $this->lang->line('apercu'); ?>"> <i class="fa fa-eye"></i> </a> 
                                        <a class="btn menu-icon vd_bd-green vd_green" data-target="<?php echo $row->id; ?>" onclick="confirm_open_folder(this)" title="<?php echo $this->lang->line('open'); ?>"> <i class="fa fa-folder-open"></i> </a> 
                                        <a class="btn menu-icon vd_bd-yellow vd_bg-yellow disabled" data-target="<?php echo $row->id; ?>" title="<?php echo $this->lang->line('toarchive'); ?>"> <i class="fa fa-archive"></i> </a> 
                                        <a class="btn menu-icon vd_bd-blue vd_blue disabled" title="<?php echo $this->lang->line('accessright'); ?>"> <i class="fa fa-key"></i> </a> 
                                        <a class="btn menu-icon vd_bd-grey vd_grey" data-type="folder" data-target="<?php echo $row->id; ?>" id="delocatefolder_<?php echo $row->id; ?>" onclick="delocation(this)" title="<?php echo $this->lang->line('delocate'); ?>"> <i class="fa fa-cut"></i> </a>
                                        <a class="btn menu-icon vd_bd-red vd_red" id="folder_<?php echo $row->id; ?>" data-target="<?php echo $row->id; ?>" onclick="conf_delete_folder(this)" title="<?php echo $this->lang->line('delete'); ?>"> <i class="fa fa-trash-o"></i> </a>
                                    </td>
                                </tr>
                                <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div style="padding-top:10px;" id="tab_list_sharedfile" class="tab-pane"> 
                <table  data-totalRow ="0" class="table table-hover" id="doc_list_sharedfile">
                    <thead>
                        <tr>
                            <th class="ac">
                                #
                            </th>
                            <th>
                                <?php echo $this->lang->line('filename'); ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('filetype'); ?>
                            </th>
                            <th class="ac">
                                <?php echo $this->lang->line('createdate'); ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('owner'); ?>
                            </th>
                            <th class="ac">
                                <?php echo $this->lang->line('action'); ?>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        if ($sharedFile) {
                            $img_ex = array('jpeg', 'jpg', 'tif', 'gif', 'bmp', 'png');
                            foreach ($sharedFile as $row) {
                                $fct = 'mesdoc_alert_previews_impossible()';
                                $ex = strtolower(pathinfo($row->generatedName, PATHINFO_EXTENSION));
                                if ($ex == 'pdf') {
                                    $fct = 'mesdoc_displays_file_pdf(this,' . $row->idOwner . ')';
                                } elseif (in_array($ex, $img_ex)) {
                                    $fct = 'mesdoc_displays_file_img(this,' . $row->idOwner . ')';
                                }
                                //if ($row->isArchieved == 1) {
                                ?>
                                <tr>
                                    <td class="ac"><?php echo ++$i; ?></td>
                                    <td><i class="<?php echo gl_get_file_icon_class($row->generatedName) ?>"></i> <?php echo $row->fileName; ?></td>
                                    <td><?php echo gl_get_file_type($row->generatedName) ?></td>
                                    <td class="ac"><?php echo gl_format_date($row->createdOn); ?></td>
                                    <td><?php echo $row->owner; ?></td>
                                    <td class="menu-action ac">
                                        <a class="btn menu-icon vd_bd-blue vd_blue" href="javascript:" data-fname="<?php echo $row->generatedName ?>" onclick="<?php echo $fct; ?>" title="<?php echo $this->lang->line('apercu'); ?>"> <i class="fa fa-eye"></i> </a> 
                                        <a class="btn menu-icon vd_bd-green vd_green" href="<?php echo base_url() . "ged/download_file/" . $row->createdBy . "_" . $row->id . "/" . $row->generatedName; ?>" title="<?php echo $this->lang->line('download'); ?>"> <i class="fa fa-download"></i> </a> 
                                    </td>
                                </tr>
                                <?php
                                //}
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div id="tab_list_repertoirepublic" class="tab-pane"> 
                <div class="width-100 text-left koriss-btn-action">
                    <button onclick="mydoc_import_public_file()" class="btn btn-primary"> <i class="fa fa-upload"></i> <?php echo $this->lang->line('importfile'); ?></button>
                </div>
                <table data-totalRow ="0" class="table table-hover" id="doc_list_repertoirepublic">
                    <thead>
                        <tr>
                            <th class="ac">
                                #
                            </th>
                            <th>
                                <?php echo $this->lang->line('filename'); ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('filetype'); ?>
                            </th>
                            <th class="ac">
                                <?php echo $this->lang->line('createdate'); ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('owner'); ?>
                            </th>
                            <th class="ac">
                                <?php echo $this->lang->line('action'); ?>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        if ($rsPublicfile) {
                            $img_ex = array('jpeg', 'jpg', 'tif', 'gif', 'bmp', 'png');
                            foreach ($rsPublicfile as $row) {
                                $fct = 'mesdoc_alert_previews_impossible()';
                                $ex = strtolower(pathinfo($row->generatedName, PATHINFO_EXTENSION));
                                if ($ex == 'pdf') {
                                    $fct = 'mesdocpub_displays_file_pdf(this,' . $row->idOwner . ')';
                                } elseif (in_array($ex, $img_ex)) {
                                    $fct = 'mesdocpub_displays_file_img(this,' . $row->idOwner . ')';
                                }
                                //if ($row->isArchieved == 1) {
                                ?>
                                <tr>
                                    <td class="ac"><?php echo ++$i; ?></td>
                                    <td><i class="<?php echo gl_get_file_icon_class($row->generatedName) ?>"></i> <?php echo $row->fileName; ?></td>
                                    <td><?php echo gl_get_file_type($row->generatedName) ?></td>
                                    <td class="ac"><?php echo gl_format_date($row->createdOn); ?></td>
                                    <td><?php echo $row->owner; ?></td>
                                    <td class="menu-action ac">
                                        <a class="btn menu-icon vd_bd-blue vd_blue" href="javascript:" data-fname="<?php echo $row->generatedName ?>" onclick="<?php echo $fct; ?>" title="<?php echo $this->lang->line('apercu'); ?>"> <i class="fa fa-eye"></i> </a> 
                                        <a class="btn menu-icon vd_bd-green vd_green" href="<?php echo base_url() . "ged/download_publicfile/" . $row->generatedName; ?>" title="<?php echo $this->lang->line('download'); ?>"> <i class="fa fa-download"></i> </a> 
                                        <a class="btn menu-icon vd_bd-red vd_red" data-target="<?php echo $row->id; ?>" data-targetFile="<?php echo $row->generatedName; ?>" id="delete_pub_file_<?php echo $row->id; ?>" onclick="conf_delete_public_file(this)" title="<?php echo $this->lang->line('delete'); ?>"> <i class="fa fa-trash-o"></i> </a>
                                    </td>
                                </tr>
                                <?php
                                //}
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>          
    </div>
</div> <!-- Main content end -->

<koriss class="hide" id="mydoc_create_folder">
    <!--
    <div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
        <div style="margin-bottom: 10px;" class="panel-heading vd_bg-grey">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-folder-o"></i> 
                </span><?php echo $this->lang->line('newfolder'); ?></h3>

        </div>
       
            <div class="row">
              <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <div class="col-sm-12 controls">
                        <input id="doc_folder_name"  placeholder="<?php echo $this->lang->line('foldername'); ?>" class="validate[required, minSize[1], maxSize[32]]" type="text">
                    </div>
                </div>
              </div>
            </div>
    </div>
    -->
</koriss>

<koriss class="hide" id="koriss_mydoc_import_file">
    <!--
    <div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
        <div style="margin-bottom: 10px;" class="panel-heading vd_bg-grey">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-file-o"></i> 
                </span><?php echo $this->lang->line('newfile'); ?></h3>

        </div>
        <input onchange="set_import_File(this)" style="display: none"  class="avatar-input" id="__avatar_import_Input" name="avatar_file" type="file">
            <input type="hidden" name="parentFolder"  value="<?php echo $target_code; ?>"/>
   
            <div class="row">
              <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <div class="col-sm-8 controls">
                        <input id="doc_file_name" name="doc_file_name"  placeholder="<?php echo $this->lang->line('filename'); ?>" class="validate[required, minSize[1], maxSize[32]]" type="text">
                    </div>
                    <div class="col-sm-4 controls">
                        <button title="<?php echo $this->lang->line('selectfile'); ?>" id="btn_import_select_file" onclick="import_select_file(this)" type="button" class="btn btn-primary"><i class="fa fa-link"></i></button>
                    </div>
                </div>
              </div>
            </div>
    </div>
    -->
</koriss>

<koriss class="hide" id="koriss_search_files">
    <!--
    <div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
        <div style="margin-bottom: 10px;" class="panel-heading vd_bg-grey">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-file-o"></i> 
                </span><?php echo $this->lang->line('search'); ?></h3>

        </div>
        <input onchange="set_import_File(this)" style="display: none"  class="avatar-input" id="__avatar_import_Input" name="avatar_file" type="file">
            <div class="row">
              <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <div class="col-sm-12 controls">
                        <input id="search_para_fname" name="fname"  placeholder="<?php echo $this->lang->line('filename'); ?>" class="validate[required, minSize[1], maxSize[32]]" type="text">
                    </div>
                </div>
              </div>
            </div>
    </div>
    -->
</koriss>

<koriss id="koriss_folder_liste">
    <option></option>
    <option value="0">/</option>
    <?php $rsFolder_list->getSelectOption("folderName"); ?>
</koriss>

<koriss id="koriss_emplacement_liste">
    <option></option>
    <?php $emplacement->getSelectOption("libelle"); ?>
</koriss>

<koriss class="hide" id="koriss_rpt_mesdoc_header">
    <div style="margin-bottom: 10px; background: #424242;" class="panel-heading">
        <h3 style="color: #FFF;" class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('apercu'); ?></h3>
        <div style="margin-top: 20px; margin-right: 10px;" class="vd_panel-menu">
            <div  class="menu entypo-icon forbiden" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>
</koriss>

<script type="text/javascript">
     var ajax_import_file_data = null;
        jQuery(document).ready(function ($) {
            if (!skipreadyfunction) {
                var oTable = $("#doc_list_personnalfile, #doc_list_archievedfile , #doc_list_sharedfile, #doc_list_repertoirepublic").dataTable({
                    "language": {
                        "url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
                    "iDisplayLength": 10,
                    "aLengthMenu": [10, 25, 50, 100],
                    "sPaginationType": "full_numbers", "aoColumns":
                            [
                                null,
                                null,
                                null,
                                null,
                                null,
                                {"bSortable": false}
                            ]
                });
            }
            clear_menu_errors();

        });

        skipreadyfunction = true;
        
        
        function import_select_file(me){
             $("#__avatar_import_Input").trigger("click");
        }
        
        function set_import_File(me){
            if($("#__avatar_import_Input").length){
                var avatarForm = $("#_avatar_form_imoprtfile");
                ajax_import_file_data = new FormData(avatarForm[0]);
                $("#btn_import_select_file").attr("class","btn btn-warning");
                $("#btn_import_select_file").attr("title","<?php echo $this->lang->line('cancelselectedfile'); ?>");
                $("#btn_import_select_file").attr("onclick","mydoc_removeFile(this)");
                $("#btn_import_select_file").html("<i class='fa fa-unlink'></i>");
            }else{
                ajax_import_file_data = null;
            }
        }
        
        function mydoc_removeFile(){
            ajax_import_file_data = null;
            $("#btn_import_select_file").attr("class","btn btn-primary");
            $("#btn_import_select_file").attr("onclick","import_select_file(this)");
            $("#btn_import_select_file").attr("title","<?php echo $this->lang->line('selectfile'); ?>");
            $("#btn_import_select_file").html("<i class='fa fa-link'></i>");
        }
        
       function mydoc_import_file() {
            var footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true"><?php echo $this->lang->line('close') ?></button> <button class="btn btn-primary" type="button" title="<?php echo $this->lang->line('search'); ?>" onclick="conf_uploadfile(this)"> <i class="fa fa-save"></i> <?php echo $this->lang->line('save'); ?></button>',
                    content = '<form id="_avatar_form_imoprtfile" class="avatar-form" action="<?php echo base_url(); ?>ged/upload_file_in" enctype="multipart/form-data" method="post">' + $("#koriss_mydoc_import_file").html() + '</form>';
            content = content.replace("<!--", "").replace("-->", "");
            popupform(content, false, footer);
        }
        
        function mydoc_import_public_file() {
            var footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true"><?php echo $this->lang->line('close') ?></button> <button class="btn btn-primary" type="button" title="<?php echo $this->lang->line('search'); ?>" onclick="conf_upload_public_file(this)"> <i class="fa fa-save"></i> <?php echo $this->lang->line('save'); ?></button>',
                    content = '<form id="_avatar_form_imoprtfile" class="avatar-form" action="<?php echo base_url(); ?>ged/upload_public_file_in" enctype="multipart/form-data" method="post">' + $("#koriss_mydoc_import_file").html() + '</form>';
            content = content.replace("<!--", "").replace("-->", "");
            popupform(content, false, footer);
        }
        
        function mydoc_search_file(){
            var footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true"><?php echo $this->lang->line('close') ?></button> <button class="btn btn-primary" type="button" title="<?php echo $this->lang->line('search'); ?>" onclick="search_user_files(this)"> <i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>',
                    content = $("#koriss_search_files").html();
            content = content.replace("<!--", "").replace("-->", "");
            popupform(content, false, footer);
        }
        
        function search_user_files(){
            fname =  $('#search_para_fname').val();
            closepopupform();
            ajaxview('<?php echo base_url(); ?>ged/search_files',null,"fname="+fname);
        }
        
        function conf_uploadfile(){
            if(ajax_import_file_data == null){
                notify("<?php echo $this->lang->line('selectfile'); ?>", null, "warning");
                exit();
            }
           var a = $("#doc_folder_name").validationEngine("validate");
           if(a){
               confirmbox("ajax_uploadfile()");
           }
        }
        
        function ajax_uploadfile(){
            var avatarForm = $("#_avatar_form_imoprtfile");
            ajax_data = new FormData(avatarForm[0]);
            try {
                if (!!window.FormData) {
                    $.ajax({
                        url: "<?php echo base_url(); ?>ged/upload_file_in",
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
                                    ajaxview('<?php echo base_url(); ?>ged/index');
                                    break;
                                case "folder_exist":
                                    notify("<?php echo $this->lang->line('folder_exist'); ?>", null, "error");
                                    break;
                                case "fail_mkdir":
                                    notify("<?php echo $this->lang->line('fail_mkdir'); ?>", null, "error");
                                    break;
                                case "dir_not_writable":
                                    notify("<?php echo $this->lang->line('dir_not_writable'); ?>", null, "error");
                                    break;
                                case "fail_insert":
                                     notify("<?php echo $this->lang->line('fail_insert'); ?>", null, "error");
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
        
        function conf_upload_public_file(){
            if(ajax_import_file_data == null){
                notify("<?php echo $this->lang->line('selectfile'); ?>", null, "warning");
                exit();
            }
           confirmbox("ajax_upload_public_file()");
        }
        
        function ajax_upload_public_file(){
            var avatarForm = $("#_avatar_form_imoprtfile");
            ajax_data = new FormData(avatarForm[0]);
            try {
                if (!!window.FormData) {
                    $.ajax({
                        url: "<?php echo base_url(); ?>ged/upload_public_file_in",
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
                                    ajaxview('<?php echo base_url(); ?>ged/index');
                                    break;
                                case "folder_exist":
                                    notify("<?php echo $this->lang->line('folder_exist'); ?>", null, "error");
                                    break;
                                case "fail_mkdir":
                                    notify("<?php echo $this->lang->line('fail_mkdir'); ?>", null, "error");
                                    break;
                                case "dir_not_writable":
                                    notify("<?php echo $this->lang->line('dir_not_writable'); ?>", null, "error");
                                    break;
                                case "fail_insert":
                                     notify("<?php echo $this->lang->line('fail_insert'); ?>", null, "error");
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
        
        function confirm_open_folder(me){
            ajaxview('<?php echo base_url(); ?>ged/index',null,"parent_folder="+ $(me).attr("data-target"));
        }
        
        function conf_delete_folder(me){
            confirmbox("delete_folder('"+ $(me).attr("id") +"')");
        }
        function delete_folder(me){
           me = "#"+me;
           try{
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url() ?>ged/delete_folder",
                    data: {
                        target: $(me).attr("data-target")
                    },
                    success: function (data) {
                        result = isjson(data);
                        switch(result && $.trim(result.status)){
                            case "success":
                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                var oTable = $("#doc_list_personnalfile").DataTable();
                                oTable.row($(me).parent().parent())
                                        .remove()
                                        .draw();
                                break;
                            case "folder_not_empty":
                                notify("<?php echo $this->lang->line('folder_not_empty'); ?>", null, "error");
                                break;
                            case "fail_delete":
                                notify("<?php echo $this->lang->line('fail_delete'); ?>", null, "error");
                                break;
                            default:
                                notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                        }
                    }
                }); 
            } catch (err) {
                
            }   
        }
        
        function mydoc_new_folder_form() {
            var footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true"><?php echo $this->lang->line('close') ?></button> <button class="btn btn-primary" type="button" title="<?php echo $this->lang->line('search'); ?>" onclick="conf_save_new_folder(this)"> <i class="fa fa-save"></i> <?php echo $this->lang->line('save'); ?></button>',
                    content = '<form id="form_new_folder" class="form-horizontal"> ' + $("#mydoc_create_folder").html() + '</form>';
            content = content.replace("<!--", "").replace("-->", "");
            popupform(content, false, footer);
        }
        
         function conf_cancelarchive_file(me) {
            confirmbox("cancel_archive_file('"+ $(me).attr("id") +"')");
        }
        
        function cancel_archive_file(me){
            me = "#"+me;
            try{
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url() ?>ged/cancel_archive_file",
                    data: {
                        target: $(me).attr("data-target")
                    },
                    success: function (data) {
                        result = isjson(data);
                        switch(result && $.trim(result.status)){
                            case "success":
                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                ajaxview('<?php echo base_url(); ?>ged/index',null,"parent_folder=" + $("#current_folder").attr("data-target"));
                                break;
                            default:
                                notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                        }
                    }
                }); 
                closepopupform();
            } catch (err) {
                
            } 
        }
    
        function conf_save_new_folder() {
            if ($("#doc_folder_name").validationEngine("validate")) {
                confirmbox("save_new_folder()");
            }
        }
        
        function save_new_folder(){
            try{
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url() ?>ged/save_new_folder",
                    data: {
                        parentFolder: $("#current_folder").attr("data-target"),
                        folderName: $("#doc_folder_name").val()
                    },
                    success: function (data) {
                        result = isjson(data);
                        switch(result && $.trim(result.status)){
                            case "success":
                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                ajaxview('<?php echo base_url(); ?>ged/index');
                                break;
                            case "folder_exist":
                                notify("<?php echo $this->lang->line('folder_exist'); ?>", null, "error");
                                break;
                            case "fail_mkdir":
                                notify("<?php echo $this->lang->line('fail_mkdir'); ?>", null, "error");
                                break;
                            case "dir_not_writable":
                                notify("<?php echo $this->lang->line('dir_not_writable'); ?>", null, "error");
                                break;
                            case "fail_insert":
                                 notify("<?php echo $this->lang->line('fail_insert'); ?>", null, "error");
                                break;
                            default:
                                notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                        }
                    }
                }); 
                closepopupform();
            } catch (err) {
                
            } 
        }
        
        function confirm_open_folder(me){
            ajaxview('<?php echo base_url(); ?>ged/index',null,"parent_folder="+ $(me).attr("data-target"));
        }
        
        function conf_delete_folder(me){
            confirmbox("delete_folder('"+ $(me).attr("id") +"')");
        }
        function delete_folder(me){
           me = "#"+me;
           try{
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url() ?>ged/delete_folder",
                    data: {
                        target: $(me).attr("data-target")
                    },
                    success: function (data) {
                        result = isjson(data);
                        switch(result && $.trim(result.status)){
                            case "success":
                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                var oTable = $("#doc_list_personnalfile").DataTable();
                                oTable.row($(me).parent().parent())
                                        .remove()
                                        .draw();
                                break;
                            case "folder_not_empty":
                                notify("<?php echo $this->lang->line('folder_not_empty'); ?>", null, "error");
                                break;
                            case "fail_delete":
                                notify("<?php echo $this->lang->line('fail_delete'); ?>", null, "error");
                                break;
                            default:
                                notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                        }
                    }
                }); 
            } catch (err) {
                
            }   
        }
        
        function conf_delete_public_file(me){
            confirmbox("delete_public_file('"+ $(me).attr("id") +"')");
        }
        
        function delete_public_file(me){
           me = "#"+me;
           try{
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url() ?>ged/delete_public_file",
                    data: {
                        target: $(me).attr("data-target"),
                        targetFile : $(me).attr("data-targetFile")
                    },
                    success: function (data) {
                        result = isjson(data);
                        switch(result && $.trim(result.status)){
                            case "success":
                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                var oTable = $("#doc_list_repertoirepublic").DataTable();
                                oTable.row($(me).parents('tr'))
                                        .remove()
                                        .draw();
                                break;
                            default:
                                notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                        }
                    }
                }); 
            } catch (err) {
                
            }   
        }
        
        function conf_delete_file(me){
            confirmbox("delete_file('"+ $(me).attr("id") +"')");
        }
        
        function delete_file(me){
           me = "#"+me;
           try{
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url() ?>ged/delete_file",
                    data: {
                        target: $(me).attr("data-target"),
                        targetFile : $(me).attr("data-targetFile")
                    },
                    success: function (data) {
                        result = isjson(data);
                        switch(result && $.trim(result.status)){
                            case "success":
                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                var oTable = $("#doc_list_personnalfile").DataTable();
                                oTable.row($(me).parent().parent())
                                        .remove()
                                        .draw();
                                break;
                            default:
                                notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                        }
                    }
                }); 
            } catch (err) {
                
            }   
        }
        
        function edit_file_access_right(me){
           var param = "target=" + $(me).attr("data-target")+"&path_title=" +$(me).attr("data-fileName");
                ajaxpopupform('<?php echo base_url(); ?>ged/edit_file_access_right', false, false, "lg", param);
        }
        
        function conf_delocation(me){
            confirmbox("ajax_delocation('"+ $(me).attr("data-target") +"','"+ $(me).attr("data-type") +"')");
        }
        
        function  ajax_delocation(target,type) {
            
            try{
                var dest = $("#_destination").val();
                
                closepopupform();
                if(target==dest){
                    return 0;
                }
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url() ?>ged/delocation_folder_file",
                    data: {
                        target: target,
                        dest: dest,
                        type: type
                    },
                    success: function (data) {
                        result = isjson(data);
                        switch(result && $.trim(result.status)){
                            case "success":
                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                ajaxview('<?php echo base_url(); ?>ged/index');
                                break;
                            default:
                                notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                        }
                    }
                }); 
                closepopupform();
            } catch (err) {
                
            }
         }
       
         function conf_archive_file(me) {
            confirmbox("archive_file("+ $(me).attr('data-target') +","+ $('#_emplacement_').val() +")");
        }
        
        function archive_file(target,emplacement){
            closepopupform();
            try{
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url() ?>ged/archive_file",
                    data: {
                        target: target,
                        emplacement: emplacement
                    },
                    success: function (data) {
                        result = isjson(data);
                        switch(result && $.trim(result.status)){
                            case "success":
                                notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                                ajaxview('<?php echo base_url(); ?>ged/index',null,"parent_folder=" + $("#current_folder").attr("data-target"));
                                break;
                            default:
                                notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                        }
                    }
                }); 
                closepopupform();
            } catch (err) {
                
            } 
        }
        
        
        function archive_select_emplacemet(me) {
            var target = $(me).attr("data-target");
            var content = '<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">\
                            <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">\
                                <h3 class="panel-title"> <span class="menu-icon"> \
                                        <i class="fa fa-paste"></i> \
                                    </span><?php echo $this->lang->line('archive'); ?></h3>\
                                  <div class="vd_panel-menu"> \
                                        <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div> \
                                   </div> \
                            </div>\
                            <form class="form-horizontal"> \
                           <div class="form-group"> \
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line("selectemplacement"); ?></label>\
                            <div class="col-sm-6 controls">\
                                <select  id="_emplacement_" class="width-100"></select>\
                            </div> \
                            <div class="col-sm-2"><button  data-target="'+ target +'" class="btn btn-sm btn-primary" type="button" title="<?php echo $this->lang->line('save'); ?>" onclick="conf_archive_file(this)"> <i class="fa fa-floppy-o"></i></button></div> \
                        </div> \
                        </form>\
                     </div>';

            popupform(content);
            
            $("#_emplacement_").html($("#koriss_emplacement_liste").html()).select2();
            $("#_emplacement_").select2();
    }
    
    function delocation(me) {
            var type = $(me).attr("data-type"),
                target = $(me).attr("data-target");
            var content = '<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">\
                            <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">\
                                <h3 class="panel-title"> <span class="menu-icon"> \
                                        <i class="fa fa-paste"></i> \
                                    </span><?php echo $this->lang->line('paste'); ?></h3>\
                                  <div class="vd_panel-menu"> \
                                        <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div> \
                                   </div> \
                            </div>\
                            <form class="form-horizontal"> \
                           <div class="form-group"> \
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line("destinationfolder"); ?></label>\
                            <div class="col-sm-6 controls">\
                                <select id="_destination" class="width-100"></select>\
                            </div> \
                            <div class="col-sm-2"><button data-type="'+ type +'" data-target="'+ target +'" class="btn btn-sm btn-primary" type="button" title="<?php echo $this->lang->line('save'); ?>" onclick="conf_delocation(this)"> <i class="fa fa-floppy-o"></i></button></div> \
                        </div> \
                        </form>\
                     </div>';

            var footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true"><?php echo $this->lang->line('close') ?></button> <button class="btn btn-primary" type="button" title="<?php echo $this->lang->line('validate'); ?>" onclick="conf_save_abscence(this)"> <i class="fa fa-check"></i> <?php echo $this->lang->line('validate'); ?></button>';


            popupform(content);
            
            $("#_destination").html($("#koriss_folder_liste").html()).select2();
            $("#_destination").select2();
    }
    
    function mesdoc_displays_file_img(me, owner) {
        popupform($('#koriss_rpt_mesdoc_header').html() + '<div class="thumbnail"><img style="width:100%;" src="<?php echo base_url() . 'dbfiles/ged/doc_'.$idInstitution.'/root_for_user_' ?>' + owner + '/' + $(me).attr('data-fname') + '"></div>', false, false, 'lg');
    }

    function mesdoc_alert_previews_impossible() {
        notify("<?php echo $this->lang->line('impodisplayfile'); ?>", null, "warning");
    }

    function mesdoc_displays_file_pdf(me, owner) {
        popupform($('#koriss_rpt_mesdoc_header').html() + '<div class="width-100 ks-rpt-contenair"><object style="width: 100%; height: 100%;" data="<?php echo base_url() . 'dbfiles/ged/doc_'.$idInstitution.'/root_for_user_' ?>' + owner + '/' + $(me).attr('data-fname') + '" type="application/pdf"> <p>Not found</p></object></div>', false, false, 'lg');
    }
    
    function mesdocpub_displays_file_pdf(me) {
        popupform($('#koriss_rpt_mesdoc_header').html() + '<div class="width-100 ks-rpt-contenair"><object style="width: 100%; height: 100%;" data="<?php echo base_url() . 'dbfiles/ged/public/' ?>' + $(me).attr('data-fname') + '" type="application/pdf"> <p>Not found</p></object></div>', false, false, 'lg');
    }
    
    function mesdocpub_displays_file_img(me) {
        popupform($('#koriss_rpt_mesdoc_header').html() + '<div class="thumbnail"><img style="width:100%;" src="<?php echo base_url() . 'dbfiles/ged/public/' ?>' + $(me).attr('data-fname') + '"></div>', false, false, 'lg');
    }
    
    

</script>

