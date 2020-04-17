<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('RESSCHOLA'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('parameter'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('evaluationlist'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div id="evaluation_content" class="vd_content-section clearfix"> <!-- Main content start -->
    <h1 class="page-title">
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('evaluationlist'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"><i class="fa fa-wrench"></i> <?php echo $this->lang->line('searchparam'); ?></h3>
            <div class="vd_panel-menu">
                <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
            </div>
        </div>
        <div class="panel-body" style="display: block; padding: 10px 0 0;">
            <div  class="tab-content mgbt-xs-20">
                <div id="tab_para" class="tab-pane active">
                    <form role="form" action="#" class="form-horizontal">
                        <div style="margin-top: 10px;" class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line('filiere'); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="evaluation_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsfiliere->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line('niveau'); ?></label>
                                    <div class="col-md-8 controls">
                                        <select  onchange="ev_filter_periode(this)" id="evaluation_niveau" name="niveau" placeholder="<?php echo $this->lang->line("niveau"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsniveau->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("anneescholaire"); ?></label>
                                    <div class="col-md-8 controls">
                                        <select onchange="bulletin_filter_liste_periode(this)" id="anneescholaire" placeholder="<?php echo $this->lang->line("anneescholaire"); ?>" class="validate[required] width-100">
                                            <?php $rsAnnee->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line('periode'); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="evaluation_periode" name="niveau" placeholder="<?php echo $this->lang->line("periode"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsperiode->getSelectOption("description", FALSE, array('idNiveau')); ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="panel-footer ar">
                <button onclick="evaluation_recherche()" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
            </div>  
        </div>
    </div>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon">
                    <i class="fa fa-puzzle-piece"></i>
                </span><?php echo $this->lang->line('evaluationlist'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/evaluation')" > <i class="fa fa-refresh"></i> </div>
                <div onclick="minimize(this)" data-redirect-link="<?php echo base_url(); ?>resultatscholaire/home" data-window-type="flatdiv" data-title="<?php echo $this->lang->line('evaluation'); ?>" class="menu entypo-icon"> <i class="fa fa-minus"></i> </div>
                <div  data-redirect-link="<?php echo base_url(); ?>resultatscholaire/home" onclick="closewindow(this)" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <!-- Table -->
        <div class="table-responsive">
            <div class="width-100 text-right koriss-btn-action">
                <button onclick="evaluation_new()" class="btn btn-primary"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('addevalu'); ?></button>
            </div>
            <table class="table table-hover" id="evaluation_datatable">
                <thead>
                    <tr>
                        <th class="ac">
                            #
                        </th>
                        <th>
                            <?php echo $this->lang->line('date'); ?>
                        </th>
                        <th>
                            <?php echo $this->lang->line('code'); ?>
                        </th>
                        <th>
                            <?php echo $this->lang->line('matiere'); ?>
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

<script type="text/javascript">
    jQuery(document).ready(function ($) {
        if (!skipreadyfunction) {
            var oTable = $("#evaluation_datatable").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                            echo $this->session->userdata('language');
                            ;
                            ?>.js"},
                "iDisplayLength": 5,
                "aLengthMenu": [5, 10, 25, 50, 100],
                "sPaginationType": "full_numbers"
            });

        }
        $("#evaluation_content select").select2({allowClear:true});
         $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
    });
    skipreadyfunction = true;
    
    function ev_filter_periode(){
        var niveau = $('#evaluation_niveau').val();
        $('#evaluation_periode option').each(function(){
            if($(this).attr('data-idNiveau') == niveau ){
                $(this).removeClass('hide');
            }else{
                $(this).addClass('hide');
            }
        });
    }

    function evaluation_new() {
        ajaxpopupform("<?php echo base_url(); ?>resultatscholaire/new_evaluation", false, false, "lg");
    }
    
    function evaluation_confdel_record(me) {
        confirmbox("evaluation_del_record('" + $(me).attr("id") + "')", "<?php echo $this->lang->line('jsconfdeletemsg'); ?>", null, "error");
    }

    function evaluation_del_record(target) {
        var id = $("#" + target).attr("data-id"), doc = $("#" + target).attr("data-doc");
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/delete_evaluation",
                data: {
                    id: id,
                    doc: doc
                },
                success: function (data) {
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        var oTable = $("#evaluation_datatable").DataTable();
                        oTable.row($("#" + target).parents('tr'))
                                .remove()
                                .draw();
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {

        }
    }

    function evaluation_recherche(me) {
        var oTable = $("#evaluation_datatable").dataTable();
        oTable.fnClearTable();
        wait();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resultatscholaire/evaluation_recherche",
                data: {
                    annee: $('#anneescholaire').val(),
                    periode:  $('#evaluation_periode').val(),
                    filiere:  $('#evaluation_filiere').val(),
                    niveau:  $('#evaluation_niveau').val(),
                },
                success: function (data) {
                    unwait();
                    var result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        var n = result.records.length, i = 0;
                        for (i = 0; i < n; i++) {
                            var btn = '<button id="ev_del_'+ result.records[i].id  +'" data-doc="'+ result.records[i].fichierExterne +'" data-id="'+ result.records[i].id +'" onclick="evaluation_confdel_record(this)" type="button" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i></button>';
                            var action = (result.records[i].isUpdateable ==0) ? '':btn;
                             btn = action + ((result.records[i].fichierExterne == "" || result.records[i].fichierExterne == null) ? ' <button class="btn btn-sm btn-info" disabled ><i class="fa fa-download"></i></button>' : ' <a class="btn btn-sm btn-info" href="<?php echo base_url(); ?>resultatscholaire/download_evaluation_file/' + result.records[i].fichierExterne + '"><i class="fa fa-download"></i></a>');
                            var a = oTable.fnAddData(['<td><div class="ac width-100"> ' + (i + 1) + '</div></td>',
                                                    '<td>' + result.records[i].dateComposition + '</td>',
                                                    '<td>' + result.records[i].code + '</td>',
                                                    '<td>' + result.records[i].matiere + '</td>',
                                                    '<td><div class="ac">'+ btn +'</div></td>'
                            ]);
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            notify(err, null, "error");
        }
    }


</script>

