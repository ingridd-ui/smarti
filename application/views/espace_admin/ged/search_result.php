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
    <div class="panel widget">
        <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-folder-open"></i> 
                </span><?php echo $this->lang->line('searchresult'); ?>
            </h3>
            <div class="vd_panel-menu">
                <div  onclick="mydoc__search_file(this)" class="menu entypo-icon"> <i class="fa fa-search"></i> </div>
                <div class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
            </div>
        </div>    
        <br>               
        <div class="tab-content mgbt-xs-20">
            <div id="tab_list_sharedfile" class="tab-pane active"> 
                <table data-totalRow ="0" class="table table-hover" id="doc_list_sharedfile">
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
                            <th>
                                <?php echo $this->lang->line('emplacement'); ?>
                            </th>
                            <th class="ac">
                                <?php echo $this->lang->line('action'); ?>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        if ($files) {
                            $img_ex = array('jpeg', 'jpg', 'tif', 'gif', 'bmp', 'png');
                            foreach ($files as $row) {
                                $owner = $row->createdBy;
                                $fct = 'mesdoc_alert_previews_impossible()';
                                $ex = strtolower(pathinfo($row->generatedName, PATHINFO_EXTENSION));
                                if ($ex == 'pdf') {
                                    $fct = 'mesdoc_displays_file_pdf(this,' . $owner . ')';
                                } elseif (in_array($ex, $img_ex)) {
                                    $fct = 'mesdoc_displays_file_img(this,' . $owner . ')';
                                }
                                //if ($row->isArchieved == 1) {
                                ?>
                                <tr>
                                    <td class="ac"><?php echo ++$i; ?></td>
                                    <td><i class="<?php echo gl_get_file_icon_class($row->generatedName) ?>"></i> <?php echo $row->fileName; ?></td>
                                    <td><?php echo gl_get_file_type($row->generatedName) ?></td>
                                    <td class="ac"><?php echo gl_format_date($row->createdOn); ?></td>
                                    <td><?php echo $row->owner; ?></td>
                                    <td><?php echo $row->emplacement; ?></td>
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

        </div>          
    </div>
</div> <!-- Main content end -->
<koriss class="hide" id="koriss__search_files">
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
                        <input id="_search_para_fname" name="fname"  placeholder="<?php echo $this->lang->line('filename'); ?>" class="validate[required, minSize[1], maxSize[32]]" type="text">
                    </div>
                </div>
              </div>
            </div>
    </div>
    -->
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
                    var oTable = $("#doc_list_personnalfile, #doc_list_archievedfile , #doc_list_sharedfile").dataTable({
                    "language": {
                            "url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
                            "iDisplayLength": 10,
                    "aLengthMenu": [10, 25, 50, 100]
                    });
                    }
                    clear_menu_errors();
                    });
                    skipreadyfunction  = true;
                    function mydoc__search_file(){
                    var footer = '<button class="btn btn-default" data-dismiss="modal" aria-hidden="true"><?php echo $this->lang->line('close') ?></button> <button class="btn btn-primary" type="button" title="<?php echo $this->lang->line('search'); ?>" onclick="_search_user_files(this)"> <i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>',
                 content = $("#koriss__search_files").html();
                    content = content.replace("<!--", "").replace("-->", "");
            popupform(content, false, footer);
        }
        
        function _search_user_files(){
            fname =  $('#_search_para_fname').val();
            closepopupform();
            ajaxview('<?php echo base_url(); ?>ged/search_files',null,"fname="+fname);
        }
       
       function mesdoc_displays_file_img(me, owner) {
        popupform($('#koriss_rpt_mesdoc_header').html() + '<div class="thumbnail"><img style="width:100%;" src="<?php echo base_url() . 'dbfiles/ged/doc_' . $idInstitution . '/root_for_user_' ?>' + owner + '/' + $(me).attr('data-fname') + '"></div>', false, false, 'lg');
        }

        function mesdoc_alert_previews_impossible() {
            notify("<?php echo $this->lang->line('impodisplayfile'); ?>", null, "warning");
        }

        function mesdoc_displays_file_pdf(me, owner) {
            popupform($('#koriss_rpt_mesdoc_header').html() + '<div class="width-100 ks-rpt-contenair"><object style="width: 100%; height: 100%;" data="<?php echo base_url() . 'dbfiles/ged/doc_' . $idInstitution . '/root_for_user_' ?>' + owner + '/' + $(me).attr('data-fname') + '" type="application/pdf"> <p>Not found</p></object></div>', false, false, 'lg');
        }
</script>

