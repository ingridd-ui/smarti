<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:"><span class="fa fa-home"></span> <?php echo $this->lang->line('bibliotheque'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('gestionlivre'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('gestionlivre'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"><i class="fa fa-wrench"></i> <?php echo $this->lang->line('parameter'); ?></h3>
            <div class="vd_panel-menu">
                <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
            </div>
        </div>
        <div class="panel-body" style="display: block; padding: 10px 0 0;">
            <div  class="tab-content mgbt-xs-20">
                <div id="tab_para" class="tab-pane active">
                    <form id="frm_chetl" role="form" action="#" class="form-horizontal">
                        <div style="margin-top: 20px;" class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("auteur"); ?></label>
                                    <div class="col-md-7 controls">
                                        <input type="text" id="lvr_sh_auteur" name="auteur" placeholder="<?php echo $this->lang->line("auteur"); ?>">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("reference"); ?></label>
                                    <div class="col-md-7 controls">
                                        <input type="text" id="lvr_sh_reference" name="reference" placeholder="<?php echo $this->lang->line("reference"); ?>">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("titre"); ?></label>
                                    <div class="col-md-7 controls">
                                        <input type="text" id="lvr_sh_titre" name="titre" placeholder="<?php echo $this->lang->line("titre"); ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line('categorie'); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="lvr_sh_categorie" name="categorie" placeholder="<?php echo $this->lang->line("categorie"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsCategorie->getSelectOption("libelle"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line('emplacement'); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="lvr_sh_emplacement" name="emplacement" placeholder="<?php echo $this->lang->line("emplacement"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsEmplacement->getSelectOption("libelle"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"> <?php echo $this->lang->line('modeaffichage'); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="lvr_sh_viewmode" name="viewmode" placeholder="<?php echo $this->lang->line('viewmode'); ?>" class="validate[required] width-100">
                                            <option value="tabulaire"><?php echo $this->lang->line('tabulaire'); ?></option>
                                            <option value="pdf">PDF</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="panel-footer ar">
                <button onclick="charge_etudiant_search()" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
            </div>  
        </div>
    </div>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon">
                    <i class="fa fa-puzzle-piece"></i>
                </span><?php echo $this->lang->line('listedeslivre'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>bibliotheque/livre')" > <i class="fa fa-refresh"></i> </div>
                <div class="menu entypo-icon"> <i class="fa fa-minus"></i> </div>
                <div  class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <!-- Table -->
        <div class="table-responsive">
            <div class="width-100 text-right koriss-btn-action">
                <button onclick="lvr_sh_new()" class="btn btn-primary"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('newlivre'); ?></button>
            </div>
            <?php
            if ($displaymode == 'pdf') {
                ?>
                <div id="report_engine_displayer" class="width-100 ks-rpt-contenair">
                    <object style='width: 100%; height: 100%;' data='<?php echo $url ?>' type='application/pdf'> <p>Not found</p></object> 
                </div>
                <?php
            } else {
                ?>
                <table class="table table-hover" id="evaluation_datatable">
                    <thead>
                        <tr>
                            <th class="ac">
                                #
                            </th>
                            <th>
                                <?php echo $this->lang->line('reference'); ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('titre'); ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('auteurs'); ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('emplacement'); ?>
                            </th>
                            <th class="ac">
                                <?php echo $this->lang->line('qtedispo'); ?>
                            </th>
                            <th class="ac">
                                <?php echo $this->lang->line('qtesortie'); ?>
                            </th>
                            <th class="ac">
                                <?php echo $this->lang->line('qtetotal'); ?>
                            </th>
                            <th style="max-width: 200px;" class="ac">
                                <?php echo $this->lang->line('action'); ?>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($dataset) {
                            $i = 1;
                            foreach ($dataset as $row) {
                                ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $row->reference ?></td>
                                    <td><?php echo $row->titre?></td>
                                    <td><?php echo $row->auteurs ?></td>
                                    <td><?php echo $row->emplacement ?></td>
                                    <td class="ac"><?php echo $row->qte ?></td>
                                    <td class="ac"><?php echo $row->qteSortie ?></td>
                                    <td class="ac"><?php echo $row->qteSortie + $row->qte  ?></td>
                                    <td class="ac">
                                        <?php
                                                if ($row->document_electro !==''){
                                        ?>
                                        <a href="<?php echo base_url() ?>bibliotheque/biblio_download_livre/<?php echo $row->document_electro ?>" title="<?php echo $this->lang->line('download'); ?>" id="btn_download_lvr_sh_<?php echo $row->id ?>"  type="button" class="btn btn-primary btn-sm"><i class="fa fa-download"></i></a>
                                        <?php
                                                }
                                        ?>
<!--                                        <button title="<?php echo $this->lang->line('view'); ?>" id="btn_edit_lvr_sh_<?php echo $row->id ?>"  type="button" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></button>-->
                                        <button onclick="lvr_sh_edit(<?php echo $row->id; ?>)" title="<?php echo $this->lang->line('edit'); ?>" id="btn_edit_lvr_sh_<?php echo $row->id ?>"  type="button" class="btn btn-warning btn-sm"><i class="fa fa-pencil"></i></button>
                                        <?php
                                                if ($row->qte==0){
                                        ?>
                                        <!--<button onclick="conf_del_livre(<?php echo $row->id ?>)" title="<?php echo $this->lang->line('delete'); ?>" id="btn_del_lvr_sh_<?php echo $row->id ?>"  type="button" class="btn btn-danger btn-sm"><i class="fa fa-trash-o"></i></button>-->
                                        <?php
                                                }
                                        ?>
                                    </td>
                                </tr>
                                <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
                <?php
            }
            ?>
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
        $("#frm_chetl select").select2({allowClear: true});
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
    });
    skipreadyfunction = true;
    function lvr_sh_new() {
        ajaxpopupform("<?php echo base_url(); ?>bibliotheque/livre_new", false, false, "lg");
    }
    
    function lvr_sh_edit(id) {
        ajaxpopupform("<?php echo base_url(); ?>bibliotheque/livre_edit", false, false, "lg", 'id='+id);
    }

    function conf_del_livre(id) {
        confirmbox('delete_livre('+ id +')');
    }

    function delete_livre(id) {
        wait();
        $.ajax({
            type: "POST",
            data: {
                id: id
            },
            url: "<?php echo base_url() . "bibliotheque/livre_delete"; ?>",
            success: function (data) {
                result = isjson(data);
                unwait();
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>bibliotheque/livre');
                            closepopupform();
                            break;
                        default :
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                            break;
                    }
                } else {
                    notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                }
            }
        });
    }

    function charge_etudiant_search() {
        var para = "search=1&categorie=" + $('#lvr_sh_categorie').val()
                + "&emplacement=" + $('#lvr_sh_emplacement').val()
                + "&auteurs=" + $('#lvr_sh_auteur').val()
                + "&reference=" + $('#lvr_sh_reference').val()
                + "&titre=" + $('#lvr_sh_titre').val()
                + "&viewmode=" + $('#lvr_sh_viewmode').val();
        ajaxview("<?php echo base_url(); ?>bibliotheque/livre", null, para);
    }
</script>

