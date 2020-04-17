<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:"><span class="fa fa-home"></span> <?php echo $this->lang->line('home'); ?></a> </li>
            <li><a href="javascript:"><?php echo $this->lang->line('generalite'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('matiere'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('matiere'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"><i class="fa fa-wrench"></i> <?php echo $this->lang->line('searchparameter'); ?></h3>
            <div class="vd_panel-menu">
                <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
            </div>
        </div>
        <div class="panel-body" style="display: block; padding: 10px 0 0;">
           <div class="tab-content mgbt-xs-20">
                <div id="tab_data" class="tab-pane active">
                    <form class="form-horizontal">
                        <div class="row">
                            <div style="margin-top:10px;" class="col-xs-12 col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("filiere"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select id="matiere_filiere" class="width-100 validate[required]">
                                            <option value="0"><?php echo $this->lang->line("filnondef"); ?></option>
                                            <?php $rsfiliere->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("niveau"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select id="matiere_niveau" class="width-100 validate[required]">
                                            <option value="0"><?php echo $this->lang->line("nivnondef"); ?></option>
                                            <?php $rsniveau->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("periode"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select id="matiere_periode" class="width-100 validate[required]">
                                            <option value="0"><?php echo $this->lang->line("periodenondef"); ?></option>
                                            <?php $rsperiode->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="panel-footer ar">
                <button onclick="matiere_export_to_pdf()" class="btn btn-info"> <i class="fa fa-file-pdf-o"></i> <?php echo $this->lang->line('lstmat'); ?></button>
                <button onclick="matiere_search(this)" type="button" class="btn btn-primary"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
            </div>  
        </div>
    </div>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('liste_matiere'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>generalite/matiere_list')" > <i class="fa fa-refresh"></i> </div>
                <div class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>
                <div class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div class="panel-body" style="display: block; padding: 10px 0 0;">
            <div class="width-100 text-right koriss-btn-action">
                <button onclick="unite_enseignement()" class="btn btn-sm btn-primary fl"> <i class="fa fa-gear"></i> <?php echo $this->lang->line('unite_enseignement'); ?></button>
                <button onclick="matiere_add_new()" class="btn btn-sm btn-primary"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('newmat'); ?></button>
            </div>
            <table class="table table-hover" id="matiere_rec_datatable">
                <thead>
                    <tr>
                        <th class="ac" style="width:60px;"><?php echo $this->lang->line('code'); ?></th>
                        <th><?php echo $this->lang->line('description'); ?></th>
                        <th><?php echo $this->lang->line('ue'); ?></th>
                        <th style="width:40px;" class="ac"><?php echo $this->lang->line('coef'); ?></th>
                        <th style="width:40px;" class="ac"><?php echo $this->lang->line('vh'); ?></th>
                        <th style="width:40px;" class="ac"><?php echo $this->lang->line('credit'); ?></th>
                        <th style="width:20px;"  class="ac"><?php echo $this->lang->line('action'); ?></th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>    

    </div>
    <div class="panel-footer ar">
    </div>
</div> <!-- Main content end -->
<koriss class="hide" id="koriss_rpt_paie">
    <div style="margin-bottom: 10px; background: #424242;" class="panel-heading">
        <h3 style="color: #FFF;" class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span> PDF</h3>
        <div style="margin-top: 20px; margin-right: 10px;" class="vd_panel-menu">
            <div  class="menu entypo-icon forbiden" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>
</koriss>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        if (!skipreadyfunction) {
            var oTable = $("#matiere_rec_datatable").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                                            echo $this->session->userdata('language'); ?>.js"},
                "iDisplayLength": 10,
                "aLengthMenu": [10, 25, 50, 100],
                "sPaginationType": "full_numbers"
            });
            $("#matiere_filiere, #matiere_niveau, #matiere_periode").select2();
        }
    });
    skipreadyfunction = true;
    
    function unite_enseignement(){
        ajaxview('<?php echo base_url(); ?>generalite/ue_list');
    }
    
    function matiere_add_new() {
        ajaxview('<?php echo base_url(); ?>generalite/matiere_new');
    }
    
    function matiere_export_to_pdf(id) {
        try {
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>generalite/matiere_export_to_pdf/pdf",
                type: "post",
                data: {
                    filiere: $('#matiere_filiere').val(),
                    niveau: $('#matiere_niveau').val(),
                    periode: $('#matiere_periode').val()
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            popupform($('#koriss_rpt_paie').html() + '<div class="width-100 ks-rpt-contenair">' + result.rpt + '</div>', false, false, 'lg');
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            unwait();
            notify("<?php echo $this->lang->line('jsfailend'); ?> : " + err, null, "error");
        }
    }


    function matiere_search() {
        var oTable = $("#matiere_rec_datatable").dataTable();
        oTable.fnClearTable();
        wait();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>generalite/matiere_get_list_bypara",
                data: {
                    filiere: $('#matiere_filiere').val(),
                    niveau: $('#matiere_niveau').val(),
                    periode: $('#matiere_periode').val()
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        var n = result.records.length, i = 0;
                        for (i = 0; i < n; i++) {
                            var btn = '<button class="btn btn-xs btn-primary" id="mat_edit_' + result.records[i].target + '" data-id="' + result.records[i].id + '"    title="<?php echo $this->lang->line('edit'); ?>"  onclick="matiere_edit(this)"> <i class="fa fa-pencil"></i> </button>';
                            var a = oTable.fnAddData([
                                '<td><div class="ac width-100"> ' + result.records[i].code + '</div></td>',
                                '<td>' + result.records[i].description + '</td>',
                                '<td>' + result.records[i].ue + '</td>',
                                '<td><div class="ac width-100">' + result.records[i].coefficient + '</div></td>',
                                '<td><div class="ac width-100">' + result.records[i].vh + '</div></td>',
                                '<td><div class="ac width-100">' + result.records[i].credit + '</div></td>',
                                '<td><div class="ac width-100">' + btn + '</div></td>'
                            ]);
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            unwait();
        }
    }
    
    function matiere_edit(me) {
        var id = $(me).attr("data-id");
        var param = "id=" + id;
        ajaxpopupform("<?php echo base_url(); ?>generalite/matiere_edit", false, false, "lg", param);
    }
    
    

</script>

