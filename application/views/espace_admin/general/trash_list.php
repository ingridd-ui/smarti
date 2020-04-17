<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li class="active"><span class="fa fa-trash-o"></span> <?php echo $this->lang->line('trash'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->



<div id="trash_list_" class="vd_content-section clearfix"> <!-- Main content start -->
    <div class="panel widget panel-bd-top">
        <div class="panel-heading vd_bg-grey">
            <h3 class="panel-title"><i class="fa fa-trash-o"></i></h3>
            <div class="vd_panel-menu">
                <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
            </div>
            <!-- vd_panel-menu --> 
        </div>
        <div class="panel-body" style="display: block; padding-left: 0; padding-right: 0;">
            <div class="row">
                <div  class="col-md-2 col-xs-6 col-sm-4">
                    <div class="trash-item">
                        <a data-title="<?php echo $this->lang->line('usergroup'); ?>" data-action="<?php echo md5("usergroup") ?>" href="javascript:" onclick="viewTrashElement(this)">
                            <div class="ifolder"></div>
                            <div class="ttext"><label><?php echo $this->lang->line('usergroup'); ?></label></div>
                        </a>
                    </div>
                </div>
                <div class="col-md-2 col-xs-6 col-sm-4">
                    <div class="trash-item">
                        <a data-title="<?php echo $this->lang->line('useraccount'); ?>" data-action="<?php echo md5("useraccount") ?>" href="javascript:" onclick="viewTrashElement(this)">
                            <div class="ifolder"></div>
                            <div class="ttext"><label><?php echo $this->lang->line('useraccount'); ?></label></div>
                        </a>
                    </div>
                </div>
                <div class="col-md-2 col-xs-6 col-sm-4">
                    <div class="trash-item">
                        <a data-title="<?php echo $this->lang->line('useraccount'); ?>" data-action="<?php echo md5("nationalite") ?>" href="javascript:" onclick="viewTrashElement(this)">
                            <div class="ifolder"></div>
                            <div class="ttext"><label><?php echo $this->lang->line('nationalite'); ?></label></div>
                        </a>
                    </div>
                </div>
                <div class="col-md-2 col-xs-6 col-sm-4">
                    <div class="trash-item">
                        <a data-title="<?php echo $this->lang->line('useraccount'); ?>" data-action="<?php echo md5("typedocument") ?>" href="javascript:" onclick="viewTrashElement(this)">
                            <div class="ifolder"></div>
                            <div class="ttext"><label><?php echo $this->lang->line('typedocument'); ?></label></div>
                        </a>
                    </div>
                </div>
                <div class="col-md-2 col-xs-6 col-sm-4">
                    <div class="trash-item">
                        <a data-title="<?php echo $this->lang->line('niveauclasse'); ?>" data-action="<?php echo md5("niveauclasse") ?>" href="javascript:" onclick="viewTrashElement(this)">
                            <div class="ifolder"></div>
                            <div class="ttext"><label><?php echo $this->lang->line('niveauclasse'); ?></label></div>
                        </a>
                    </div>
                </div>
                <div class="col-md-2 col-xs-6 col-sm-4">
                    <div class="trash-item">
                        <a data-title="<?php echo $this->lang->line('classe'); ?>" data-action="<?php echo md5("classe") ?>" href="javascript:" onclick="viewTrashElement(this)">
                            <div class="ifolder"></div>
                            <div class="ttext"><label><?php echo $this->lang->line('classe'); ?></label></div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-2 col-xs-6 col-sm-4">
                    <div class="trash-item">
                        <a data-title="<?php echo $this->lang->line('ecole'); ?>" data-action="<?php echo md5("ecole") ?>" href="javascript:" onclick="viewTrashElement(this)">
                            <div class="ifolder"></div>
                            <div class="ttext"><label><?php echo $this->lang->line('ecole'); ?></label></div>
                        </a>
                    </div>
                </div>
                <div class="col-md-2 col-xs-6 col-sm-4">
                    <div class="trash-item">
                        <a data-title="<?php echo $this->lang->line('categoryBudget'); ?>" data-action="<?php echo md5("categoryBudget") ?>" href="javascript:" onclick="viewTrashElement(this)">
                            <div class="ifolder"></div>
                            <div class="ttext"><label><?php echo $this->lang->line('categoryBudget'); ?></label></div>
                        </a>
                    </div>
                </div>
                <div class="col-md-2 col-xs-6 col-sm-4">
                    <div class="trash-item">
                        <a data-title="<?php echo $this->lang->line('sanction'); ?>" data-action="<?php echo md5("sanction") ?>" href="javascript:" onclick="viewTrashElement(this)">
                            <div class="ifolder"></div>
                            <div class="ttext"><label><?php echo $this->lang->line('sanction'); ?></label></div>
                        </a>
                    </div>
                </div>
                <div class="col-md-2 col-xs-6 col-sm-4">
                    <div class="trash-item">
                        <a data-title="<?php echo $this->lang->line('matiere'); ?>" data-action="<?php echo md5("matiere") ?>" href="javascript:" onclick="viewTrashElement(this)">
                            <div class="ifolder"></div>
                            <div class="ttext"><label><?php echo $this->lang->line('matiere'); ?></label></div>
                        </a>
                    </div>
                </div>

                <div class="col-md-2 col-xs-6 col-sm-4">
                    <div class="trash-item">
                        <a data-title="<?php echo $this->lang->line('prof'); ?>" data-action="<?php echo md5("prof") ?>" href="javascript:" onclick="viewTrashElement(this)">
                            <div class="ifolder"></div>
                            <div class="ttext"><label><?php echo $this->lang->line('prof'); ?></label></div>
                        </a>
                    </div>
                </div>

                <div class="col-md-2 col-xs-6 col-sm-4">
                    <div class="trash-item">
                        <a data-title="<?php echo $this->lang->line('personnelle'); ?>" data-action="<?php echo md5("personnelle") ?>" href="javascript:" onclick="viewTrashElement(this)">
                            <div class="ifolder"></div>
                            <div class="ttext"><label><?php echo $this->lang->line('personnelle'); ?></label></div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-2 col-xs-6 col-sm-4">
                    <div class="trash-item">
                        <a data-title="<?php echo $this->lang->line('elementsalaire'); ?>" data-action="<?php echo md5("elementsalaire") ?>" href="javascript:" onclick="viewTrashElement(this)">
                            <div class="ifolder"></div>
                            <div class="ttext"><label><?php echo $this->lang->line('elementsalaire'); ?></label></div>
                        </a>
                    </div>
                </div>
                <div class="col-md-2 col-xs-6 col-sm-4">
                    <div class="trash-item">
                        <a data-title="<?php echo $this->lang->line('biblio_author'); ?>" data-action="<?php echo md5("biblio_author") ?>" href="javascript:" onclick="viewTrashElement(this)">
                            <div class="ifolder"></div>
                            <div class="ttext"><label><?php echo $this->lang->line('biblio_author'); ?></label></div>
                        </a>
                    </div>
                </div>
                <div class="col-md-2 col-xs-6 col-sm-4">
                    <div class="trash-item">
                        <a data-title="<?php echo $this->lang->line('biblio_editeur'); ?>" data-action="<?php echo md5("biblio_editeur") ?>" href="javascript:" onclick="viewTrashElement(this)">
                            <div class="ifolder"></div>
                            <div class="ttext"><label><?php echo $this->lang->line('biblio_editeur'); ?></label></div>
                        </a>
                    </div>
                </div>
                <div class="col-md-2 col-xs-6 col-sm-4">
                    <div class="trash-item">
                        <a data-title="<?php echo $this->lang->line('biblio_categorie'); ?>" data-action="<?php echo md5("biblio_categorie") ?>" href="javascript:" onclick="viewTrashElement(this)">
                            <div class="ifolder"></div>
                            <div class="ttext"><label><?php echo $this->lang->line('biblio_categorie'); ?></label></div>
                        </a>
                    </div>
                </div>
                <div class="col-md-2 col-xs-6 col-sm-4">
                    <div class="trash-item">
                        <a data-title="<?php echo $this->lang->line('biblio_emplacement'); ?>" data-action="<?php echo md5("biblio_emplacement") ?>" href="javascript:" onclick="viewTrashElement(this)">
                            <div class="ifolder"></div>
                            <div class="ttext"><label><?php echo $this->lang->line('biblio_emplacement'); ?></label></div>
                        </a>
                    </div>
                </div>
                <div class="col-md-2 col-xs-6 col-sm-4">
                    <div class="trash-item">
                        <a data-title="<?php echo $this->lang->line('biblio_fournisseur'); ?>" data-action="<?php echo md5("biblio_fournisseur") ?>" href="javascript:" onclick="viewTrashElement(this)">
                            <div class="ifolder"></div>
                            <div class="ttext"><label><?php echo $this->lang->line('biblio_fournisseur'); ?></label></div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-2 col-xs-6 col-sm-4">
                    <div class="trash-item">
                        <a data-title="<?php echo $this->lang->line('biblio_livre'); ?>" data-action="<?php echo md5("biblio_livre") ?>" href="javascript:" onclick="viewTrashElement(this)">
                            <div class="ifolder"></div>
                            <div class="ttext"><label><?php echo $this->lang->line('biblio_livre'); ?></label></div>
                        </a>
                    </div>
                </div>
                <div class="col-md-2 col-xs-6 col-sm-4">
                    <div class="trash-item">
                        <a data-title="<?php echo $this->lang->line('fraischolaire'); ?>" data-action="<?php echo md5("fraischolaire") ?>" href="javascript:" onclick="viewTrashElement(this)">
                            <div class="ifolder"></div>
                            <div class="ttext"><label><?php echo $this->lang->line('fraischolaire'); ?></label></div>
                        </a>
                    </div>
                </div>
                <div class="col-md-2 col-xs-6 col-sm-4">
                    <div class="trash-item">
                        <a data-title="<?php echo $this->lang->line('comptebank'); ?>" data-action="<?php echo md5("comptebank") ?>" href="javascript:" onclick="viewTrashElement(this)">
                            <div class="ifolder"></div>
                            <div class="ttext"><label><?php echo $this->lang->line('comptebank'); ?></label></div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="panel widget panel-bd-top">
        <div class="panel-heading vd_bg-grey">
            <h3 class="panel-title"><i class="fa fa-trash-o"></i></h3>
            <div class="vd_panel-menu">
                <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
            </div>
            <!-- vd_panel-menu --> 
        </div>
        <div class="panel-body" style="display: block; padding-left: 0; padding-right: 0;">
            <div class="row">
                <div class="col-md-2 col-xs-6 col-sm-4">
                    <div class="trash-item">
                        <a data-title="<?php echo $this->lang->line('approdirecte'); ?>" data-action="<?php echo md5("approdirecte") ?>" href="javascript:" onclick="viewTrashElement(this)">
                            <div class="ifolder"></div>
                            <div class="ttext"><label><?php echo $this->lang->line('approdirecte'); ?></label></div>
                        </a>
                    </div>
                </div>
                <div class="col-md-2 col-xs-6 col-sm-4">
                    <div class="trash-item">
                        <a data-title="<?php echo $this->lang->line('adjuststock'); ?>" data-action="<?php echo md5("adjuststock") ?>" href="javascript:" onclick="viewTrashElement(this)">
                            <div class="ifolder"></div>
                            <div class="ttext"><label><?php echo $this->lang->line('adjuststock'); ?></label></div>
                        </a>
                    </div>
                </div>
                <div class="col-md-2 col-xs-6 col-sm-4">
                    <div class="trash-item">
                        <a data-title="<?php echo $this->lang->line('mycontacts'); ?>" data-action="<?php echo md5("mycontacts") ?>" href="javascript:" onclick="viewTrashElement(this)">
                            <div class="ifolder"></div>
                            <div class="ttext"><label><?php echo $this->lang->line('mycontacts'); ?></label></div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<style>
    .trash-item {
       max-width:140px;
       margin:auto;
       text-align: center;
    }
    .trash-item{
        text-align: center;
    }
    .ifolder{
        background: url("<?php echo base_url() ?>/assets/img/sys/folder_mac.png");
        width:100px;
        height:85px;
        margin:auto;
    }
</style>

<script type="text/javascript">

    function viewTrashElement(me) {
        var code = $(me).attr("data-action");
        var title = $(me).attr("data-title");
        ajaxpopupform("<?php echo base_url(); ?>trash/editTrash", false, false, "lg", "action=" + code + "&viewTitle=" + title);
    }
    
    $(document).ready(function () {
        $('#trash_list_ [data-action^="click-trigger"]').unbind("click").bind("click", function (e) {
                        show_data_menu(this);
                        e.stopImmediateProgation();
                    });
    });

</script>

