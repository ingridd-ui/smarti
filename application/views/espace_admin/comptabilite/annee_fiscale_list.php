<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:"><span class="fa fa-home"></span> <?php echo $this->lang->line('home'); ?></a> </li>
            <li><a href="javascript:"><?php echo $this->lang->line('comptabilite'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('exercicecompta'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('exercicecompta'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('listeexocompta'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>comptabilite/annee_fiscale_list')" > <i class="fa fa-refresh"></i> </div>
                <div class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>
                <div  class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div class="table-responsive">
            <div class="width-100 text-right koriss-btn-action">
                <button onclick="anneefiscale_add_new()" class="btn btn-sm btn-primary"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('newanneefiscale'); ?></button>
            </div>
            <!-- Table -->
            <table class="table table-hover" id="classe_rec_datatable">
                <thead>
                    <tr>
                        <th class="ac">
                            #
                        </th>
                        <th>
                            <?php echo $this->lang->line('libelle'); ?>
                        </th>
                        <th>
                            <?php echo $this->lang->line('datedebut'); ?>
                        </th>
                        <th>
                            <?php echo $this->lang->line('datefin'); ?>
                        </th>
                        <th class="ac">
                            <?php echo $this->lang->line('statut'); ?>
                        </th>
                        <th style="max-width: 200px;" class="ac">
                            <?php echo $this->lang->line('action'); ?>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $n = 0;
                    if ($dataset) {
                        foreach ($dataset as $row) {
                            ?>
                            <tr>
                                <td class="ac"><?php echo ++$n; ?></td>
                                <td>
                                    <?php echo $row->libelle; ?>
                                </td>
                                <td>
                                    <?php echo $row->dateDebut; ?>
                                </td>
                                <td>
                                    <?php echo $row->dateFin; ?>
                                </td>
                                <td class="ac">
                                    <?php echo ($row->isActif) ? $this->lang->line('active'):$this->lang->line('desactive') ?>
                                </td>
                                <td class="ac">
                                    <?php if($row->isActif) { ?>
                                    <button disabled class='btn btn-xs btn-warning' 
                                            data-id ="<?php echo $row->id; ?>" 
                                            title="<?php echo $this->lang->line('desactive'); ?>" 
                                            id="edit_anneefiscale_<?php echo $row->id; ?>"
                                           data-status="0" onclick='conf_change_status(this)'> 
                                        <i class='fa fa-sign-out'></i>
                                    </button>
                                    <?php } else{ ?>
                                    <button data-status="1" class='btn btn-xs btn-success' 
                                            data-id ="<?php echo $row->id; ?>" 
                                            title="<?php echo $this->lang->line('active'); ?>" 
                                            id="edit_anneefiscale_<?php echo $row->id; ?>"
                                            onclick='conf_change_status(this)'> 
                                        <i class='fa fa-sign-in'></i>
                                    </button>
                                    <?php } ?>
                                </td>
                            </tr>
                            <?php
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel-footer ar">
    </div>
</div> <!-- Main content end -->

<script type="text/javascript">
    jQuery(document).ready(function ($) {
        if (!skipreadyfunction) {
            var oTable = $("#classe_rec_datatable").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                    echo $this->session->userdata('language');
                    ;
                    ?>.js"},
                "iDisplayLength": 10,
                "aLengthMenu": [10, 25, 50, 100],
                "sPaginationType": "full_numbers"
            });

        }
    });
    skipreadyfunction = true;
    
    function anneefiscale_add_new(){
        ajaxpopupform("<?php echo base_url(); ?>comptabilite/annee_fiscale_new", false, false, "me");
    }

    function conf_change_status(me) {
        if ($("#frm_newanneefiscale").validationEngine("validate")) {
            confirmbox("change_status('#"+ $(me).attr('id') +"')");
        }
    }

    function change_status(me) {
        $.ajax({
            type: "POST",
            data: {
                id: $(me).attr('data-id'),
                status: $(me).attr('data-status'),
            },
            url: "<?php echo base_url() . "comptabilite/annee_fiscale_change_status"; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            ajaxview('<?php echo base_url(); ?>comptabilite/annee_fiscale_list')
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
    }

    
    
</script>

