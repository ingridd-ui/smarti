<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('gestion_etudiant'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('carteetudiant'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div class="vd_content-section clearfix"> <!-- Main content start -->
    <form id="frm_student_card" name="card" role="form" class="form-horizontal">
        <h1 class="page-title">
            <i class="fa fa-bars"></i> <?php echo $this->lang->line('carteetudiant'); ?>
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
                        <div class="row">
                            <div class="col-xs-12 col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("filiere"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select id="rpt_liste_etud_filiere" name="filiere" class="width-100 validate[required]">
                                            <option></option>
                                            <?php $rsfiliere->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("niveau"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select id="rpt_liste_etud_niveau" name="niveau" class="width-100 validate[required]">
                                            <option></option>
                                            <?php $rsniveau->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("anneescholaire"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select id="para_anneescholaire" name="annee" placeholder="<?php echo $this->lang->line("anneescholaire"); ?>" class="validate[required] width-100">
                                            <?php $rsAnnee->getSelectOption("description"); ?>
                                        </select>
                                        <input type="hidden" name="annee_txt" id="annee_txt"/>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="panel-footer ar">
                    <button onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/student_card_examplaire')" type="button" class="btn btn-primary"><i class="fa fa-cogs"></i> <?php echo $this->lang->line('examplaire'); ?></button>
                    <button onclick="liste_etudiant_cherche(this)" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                </div>  
            </div>
        </div>
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"> <span class="menu-icon"> <i class="fa fa-puzzle-piece"></i> </span><?php echo $this->lang->line('searchresult'); ?></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/student_card')" > <i class="fa fa-refresh"></i>  </div>       
                    <div data-title="<?php echo $this->lang->line('rpt_liste_etud_to_cancel'); ?>" class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>       
                    <div  class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
                </div>
            </div>
            <div  class="table-responsive">
                <div class="width-100 text-right koriss-btn-action">
                    <button type="button" onclick="generate_multiple_card()" class="btn btn-sm btn-primary"> <i class="fa fa-credit-card"></i>  <?php echo $this->lang->line('gencardpdf'); ?></button>
                </div>
                <table id="list_etudiant" class="table table-hover" >
                    <thead>
                        <tr>
                            <th class="ac" style="max-width:30px;"><input onchange="check_or_uncheck(this)" type="checkbox" /></th>
                            <th><?php echo $this->lang->line('matricule'); ?></th>
                            <th><?php echo $this->lang->line('nompren'); ?></th>
                            <th><?php echo $this->lang->line('tel'); ?></th>
                            <th class="ac">
                                <?php echo $this->lang->line("action"); ?>
                            </th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
        <div class="panel-footer ar"></div>
    </form>
</div> <!-- Main content end -->


<koriss class="hide" id="koriss_rpt_studentcard_header">
    <div style="margin-bottom: 10px; background: #424242;" class="panel-heading">
        <h3 style="color: #FFF;" class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('apercu'); ?></h3>
        <div style="margin-top: 20px; margin-right: 10px;" class="vd_panel-menu">
            <div onclick="download_card()" class="menu entypo-icon" > <i class="fa fa-download"></i> </div>
            <div onclick="print_id_card()"  class="menu entypo-icon"> <i class="fa fa-print"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>
</koriss>

<script type="text/javascript">
    $(document).ready(function () {
        if (!skipreadyfunction) {
            var oTable = $("#list_etudiant").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                            echo $this->session->userdata('language');
                            ;
                            ?>.js"},
                "iDisplayLength": 10000,
                "aLengthMenu": [10000]
            });
            $("#rpt_liste_etud_filiere, #rpt_liste_etud_niveau, #para_anneescholaire").select2();
            clear_menu_errors();
        }
    });
    
    function check_or_uncheck(me){
        var oTable = $("#list_etudiant").DataTable();
        if ($(me).is(':checked')) {
            $(oTable.rows().nodes()).find('.ck_card').each(function () {
                $(this).prop('checked', true);
            });
        } else {
            $(oTable.rows().nodes()).find('.ck_card').each(function () {
                $(this).prop('checked', false);
            });
        }
    }
    
    function VoucherSourcetoPrint(source) {
        return "<html><head><script>function step1(){\n" +
                "setTimeout('step2()', 10);}\n" +
                "function step2(){window.print();window.close()}\n" +
                "</scri" + "pt></head><body onload='step1()'>\n" +
                "<img src='" + source + "' /></body></html>";
    }

    function print_id_card() {
        var content = '<!DOCTYPE html>' +
                '<html>' +
                '<head><title></title></head>' +
                '<body onload="window.focus(); window.print(); window.close();">' +
                '<img src="' + $('#student_id_card').attr('data-src') + '" style="width: 100%;" />' +
                '</body>' +
                '</html>';
        var options = "toolbar=no,location=no,directories=no,menubar=no,scrollbars=yes,width=" + $('#student_id_card').css('width') + ",height=" + $('#student_id_card').css('height');
        var printWindow = window.open('', 'print', options);
        printWindow.document.open();
        printWindow.document.write(content);
        printWindow.document.close();
        printWindow.focus();
    }

    function download_card() {
        window.location = '<?php echo base_url() ?>gestionetudiant/student_card_download?card=' + $('#student_id_card').attr('data-src');
    }

    function liste_etudiant_cherche() {
        try {
            var oTable = $("#list_etudiant").dataTable();
            oTable.fnClearTable();
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>gestionetudiant/etudiant_get_list",
                type: "post",
                data: {
                    annee: $("#para_anneescholaire").val(),
                    filiere: $("#rpt_liste_etud_filiere").val(),
                    niveau: $("#rpt_liste_etud_niveau").val(),
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            var n = result.records.length, i = 0;
                            for (i = 0; i < n; i++) {
                                var a = oTable.fnAddData([
                                    '<td>\
                                        <div class="ac width-100"> <input value="' + result.records[i].id + '" class="ck_card" type="checkbox" name="etudiant[]" /></div>\
                                    </td>',
                                    '<td>' + result.records[i].matricule + '</td>',
                                    '<td>' + result.records[i].nompren + '</td>',
                                    '<td>' + result.records[i].tel + '</td>',
                                    '<td>\
                                        <div class="ac width-100"><button type="button" onclick="generate_student_card_by_id(' + result.records[i].id + ')" class="btn btn-xs btn-primary"><i class="fa fa-credit-card"></i></button> </div>\
                                    </td>'
                                ]);
                            }
                        } else {
                            notify("<?php echo $this->lang->line('notfoundetudiant'); ?>", null, "warning");
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            notify("<?php echo $this->lang->line('jsfailend'); ?> : " + err, null, "error");
            unwait();
        }
    }

    function generate_student_card_by_id(id) {
        try {
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>gestionetudiant/student_card_by_id",
                type: "post",
                data: {
                    etudiant: id,
                    annee: $('#para_anneescholaire').val(),
                    annee_txt: $('#para_anneescholaire option:selected').text(),
                    filiere: $('#rpt_liste_etud_filiere').val(),
                    niveau: $('#rpt_liste_etud_niveau').val()
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            popupform($('#koriss_rpt_studentcard_header').html() + '<div class=""><img id="student_id_card" class="thumbnail" data-src="' + result.img_path + '" src="' + result.img_path + '?' + new Date().getTime() + '"></div>', false, false, 'me');
                        } else {
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            notify("<?php echo $this->lang->line('jsfailend'); ?> : " + err, null, "error");
            unwait();
        }
    }
    
    function generate_multiple_card() {
        $('#annee_txt').val($('#para_anneescholaire option:selected').text());
        var avatarForm = $("#frm_student_card");
        ajax_data = new FormData(avatarForm[0]);
        try {
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>gestionetudiant/student_card_generate_multiple",
                type: "post",
                async: false,
                data: ajax_data,
                processData: false,
                contentType: false,
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                closepopupform();
                                popupform($('#koriss_rpt_studentcard_header').html() + '<div class="width-100 ks-rpt-contenair">' + result.view + '</div>', false, false, 'lg');
                                break;
                            default :
                                closepopupform();
                                notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                                break;
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            closepopupform();
        }
    }

</script>

