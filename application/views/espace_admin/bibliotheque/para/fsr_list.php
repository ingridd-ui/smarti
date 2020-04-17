<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>bibliotheque/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('bibliotheque'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('parameter'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('fournisseur'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div id="main_content_fournissseur" class="vd_content-section clearfix"> <!-- Main content start -->
    <h1 class="page-title">
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('fournisseur'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('fournissseurliste'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>bibliotheque/fournisseur')" > <i class="fa fa-refresh"></i> </div>
                <div class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>
                <div  class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div id="row_search" class="table-responsive">
            <div class="width-100 text-right koriss-btn-action">
        <button onclick="fournissseur_new()" class="btn btn-sm btn-primary"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('new'); ?></button>
            </div>
            <table class="table table-hover" id="dt_fournissseur_list">
            <thead>
                <tr>
                    <th class="ac">
                        #
                    </th>
                    <th>
                        <?php echo $this->lang->line('nom'); ?>
                    </th>
                    <th>
                        <?php echo $this->lang->line('ville'); ?>
                    </th>
                    <th>
                        <?php echo $this->lang->line('tel'); ?>
                    </th>
                    <th>
                        <?php echo $this->lang->line('email'); ?>
                    </th>
                    <th style="max-width: 200px;" class="ac">
                        <?php echo $this->lang->line('action'); ?>
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    if($list_fsr){
                        $i =1;
                        foreach ($list_fsr as $row) {
                ?>
                <tr>
                    <td class="ac"><?php echo $i++;?></td>
                    <td><?php echo $row->nom; ?></td>
                    <td><?php echo $row->ville; ?></td>
                    <td><?php echo $row->tel; ?></td>
                    <td><?php echo $row->email; ?></td>
                    <td class="ac">
                        <button type="button" class='btn btn-xs btn-primary' 
                                title="<?php echo $this->lang->line('edit'); ?>" 
                                data-id ="<?php echo $row->id; ?>"
                                id="btn_fsr_edit_<?php echo $row->id; ?>"
                                onclick='fournisseur_edit(this)'> 
                            <i class='fa fa-pencil'></i> 
                        </button>
                        <button type="button" data-id ="<?php echo $row->id; ?>" 
                                title="<?php echo $this->lang->line('delete'); ?>" 
                                class='btn btn-xs btn-danger' 
                                id="btn_fsr_delete_<?php echo $row->id; ?>" 
                                onclick='fournisseur_conf_delete(this)'> 
                            <i class='fa fa-trash-o'></i> 
                        </button>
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

<form id="frm_import_fournissseur"  enctype="multipart/form-data" class="form-horizontal hide">
    <input type="file" accept=".xls" onchange="conf_import_fournissseur()" id="file_import_fournissseur" name="import_data_fournissseur" />             
</form>

<script type="text/javascript">
    jQuery(document).ready(function ($) {
        var oTable = $("#dt_fournissseur_list, #dt_fournissseur_import").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
            echo $this->session->userdata('language');
            ;
            ?>.js"},
            "iDisplayLength": 10,
            "aLengthMenu": [5, 10, 20, 50, 100]
        });
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
    });


    function fournisseur_edit(me) {
        var para = "id=" + $(me).attr("data-id");
        ajaxpopupform("<?php echo base_url(); ?>bibliotheque/fournisseur_edit", false, false, "lg",para);
    }
    function fournissseur_new() {
        ajaxpopupform("<?php echo base_url(); ?>bibliotheque/fournisseur_new", false, false, "lg");
    }

    function fournisseur_conf_delete(me) {
        confirmbox("fournisseur_delete('" + $(me).attr("id") + "')");
    }

    function fournisseur_delete(btn) {
        var id = $("#" + btn).attr("data-id");

        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>bibliotheque/fournisseur_delete",
                data: {
                    id: id
                },
                success: function (data) {
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('msg_success'); ?>", null, "success");
                        var oTable = $("#dt_fournissseur_list").DataTable();
                        oTable.row($("#"+btn).parents("tr"))
                                .remove()
                                .draw();
                    } else {
                        notify("<?php echo $this->lang->line('msg_server_error'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            unwait();
        }

    }
    

</script>