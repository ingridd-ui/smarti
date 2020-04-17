<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:"><span class="fa fa-home"></span> <?php echo $this->lang->line('comptabilite'); ?></a> </li>
            <li><a href="javascript:"><?php echo $this->lang->line('plancomptable'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('compte'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div id="main_content_compte" class="vd_content-section clearfix"> <!-- Main content start -->
    <h1 class="page-title">
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('compte'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"><i class="fa fa-wrench"></i> <?php echo $this->lang->line('searchparam'); ?></h3>
            <div class="vd_panel-menu">
                <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
            </div>
        </div>
        <div class="panel-body" style="display: block; padding: 10px 0 0;">
            <div class="tab-content mgbt-xs-20">
                <div id="tab_para" class="tab-pane active">
                    <form id="journal_stockt_para" class="form-horizontal">
                        <div class="row">
                            <div class="col-xs-12 col-md-5">
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("compte"); ?></label>
                                    <div class="col-md-8 controls">
                                        <div class="input-group input-border"> 
                                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-gears"></i></span>
                                            <input value="" id="compte_du" name="du" class="no-bd" type="text" placeholder="<?php echo $this->lang->line("du"); ?>">
                                            <input value="" id="compte_au" name="au" class="no-bd" type="text" placeholder="<?php echo $this->lang->line("au"); ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="panel-footer ar">
                <button onclick="compte_pdf()" class="btn btn-info"> <i class="fa fa-file-pdf-o"></i> <?php echo $this->lang->line('exportpdf'); ?></button>
            </div>  
        </div>
    </div>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon">
                    <i class="fa fa-puzzle-piece"></i>
                </span><?php echo $this->lang->line('listecompte'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>comptabilite/compte_list')" > <i class="fa fa-refresh"></i> </div>
                <div class="menu entypo-icon"> <i class="fa fa-minus"></i> </div>
                <div  class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <!-- Table -->
        <div class="table-responsive">
            <div class="width-100 text-right koriss-btn-action">
                <div role="group" class="btn-group">
                        <button type="button" class="btn vd_btn vd_bg-green dropdown-toggle " data-toggle="dropdown"> <?php echo $this->lang->line('importation'); ?> <i class="fa fa-caret-down prepend-icon"></i> </button>
                        <ul class="dropdown-menu" role="menu">
                            <li><a onclick="$('#file_import_compte').click();" href="javascript:"><i class="fa fa-upload"></i> <?php echo $this->lang->line('importercompte'); ?></a></li>
                            <li class="divider"></li>
                            <li><a href="<?php echo base_url(); ?>comptabilite/compte_download_exemplaire"><i class="fa fa-download"></i> <?php echo $this->lang->line('downloadexple'); ?></a></li>
                        </ul>
                    </div>
                <button onclick="compte_new()" class="btn btn-primary"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('newcompte'); ?></button>
            </div>
            <table class="table table-hover" id="evaluation_datatable">
                <thead>
                    <tr>
                        <th class="ac">
                            #
                        </th>
                        <th>
                            <?php echo $this->lang->line('numero'); ?>
                        </th>
                        <th>
                            <?php echo $this->lang->line('intitule'); ?>
                        </th>
                        <th>
                            <?php echo $this->lang->line('classe'); ?>
                        </th>
                        <th style="max-width: 200px;" class="ac">
                            <?php echo $this->lang->line('action'); ?>
                        </th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</div> <!-- Main content end -->
<form id="frm_import_compte"  enctype="multipart/form-data" class="form-horizontal hide">
    <input type="file" accept=".xls" onchange="conf_import_compte()" id="file_import_compte" name="file_import_compte" />             
</form>
<koriss class="hide" id="koriss_rpt_compte">
    <div style="margin-bottom: 10px; background: #424242;" class="panel-heading">
        <h3 style="color: #FFF;" class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('plancomptable'); ?> / PDF</h3>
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
//            var oTable = $("#evaluation_datatable").dataTable({
//                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language') ?>.js"},
//                "iDisplayLength": 100,
//                "aLengthMenu": [5, 10, 25, 50, 100, 200, 1000],
//                "sPaginationType": "full_numbers"
//            });

            $(document).ready(function () {
                $('#evaluation_datatable').DataTable({
                    "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language') ?>.js"},
                    "pageLength": 5,
                    "aLengthMenu": [5, 10, 25, 50, 100, 200, 1000],
                    "processing": true,
                    "serverSide": true,
                    "ajax": {
                        "dataType": "json",
                        "url": "<?php echo site_url("comptabilite/compte_datatable_get_compte") ?>",
                        "type": 'POST'
                    },
                });
            });

        }
        $("#ve_filiere, #ve_niveau, #ve_viewmode").select2({allowClear: true});
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
    });
    skipreadyfunction = true;
    
    function conf_import_compte() {
        confirmbox('compte_import_data_preview()');
    }

    function compte_import_data_preview() {
        var avatarForm = $("#frm_import_compte"),
                myform = new FormData(avatarForm[0]);
        try {
            if (!!window.FormData) {
                wait();
                $.ajax({
                    url: "<?php echo base_url(); ?>comptabilite/compte_import_preview",
                    type: "post",
                    async: false,
                    data: myform,
                    processData: false,
                    contentType: false,
                    success: function (data) {
                        unwait();
                        result = isjson(data);
                        if (result && $.trim(result.status) == "success") {
                            $("#main_content_compte").fadeOut().empty().append(result.content).fadeIn();
                        } else {
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                        }
                    }
                });
            } else {
                notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
            }
        } catch (err) {
            unwait();
            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
        }
    }

    function compte_edit(id) {
        ajaxpopupform("<?php echo base_url(); ?>comptabilite/compte_edit", false, false, "me", "id=" + id);
    }

    function compte_new() {
        ajaxpopupform("<?php echo base_url(); ?>comptabilite/compte_new", false, false, "me");
    }

    function conf_delete_versement(me) {
        confirmbox('delete_versement("#' + $(me).attr('id') + '")');
    }

    function compte_pdf(me) {
        try {
            wait();
            $.ajax({
                type: "POST",
                data: {
                    compteDu: $('#compte_du').val(),
                    compteAu: $('#compte_au').val()
                },
                url: "<?php echo base_url() ?>comptabilite/compte_pdf",
                success: function (data) {
                    var result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                popupform($('#koriss_rpt_compte').html() + '<div class="width-100 ks-rpt-contenair">' + result.view + '</div>', false, false, 'lg');
                                break;
                            default :
                                notify("<?php echo $this->lang->line('msg_fail'); ?>", null, "error");
                                break;
                        }
                    } else {
                        notify("<?php echo $this->lang->line('msg_server_error'); ?>", null, "error");
                    }
                    unwait();
                }
            });
        } catch (err) {
            unwait();
            alert(err)
        }
    }

</script>

