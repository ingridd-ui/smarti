<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:"><span class="fa fa-home"></span> <?php echo $this->lang->line('comptabilite'); ?></a> </li>
            <li><a href="javascript:"><?php echo $this->lang->line('plancomptable'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('openingbalance'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('openingbalance').' : '.$exercice; ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <form class="form-horizontal" id="frm_ob">
            <div class="panel-heading bordered">
                <h3 class="panel-title"> <span class="menu-icon"> 
                        <i class="fa fa-puzzle-piece"></i> 
                    </span><?php echo $this->lang->line('listcpte'); ?></h3>
                <div class="vd_panel-menu">
                    <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>comptabilite/solde_ouverture_setting')" > <i class="fa fa-refresh"></i> </div>
                    <div class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>
                    <div  class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
                </div>
            </div>
            <div style="margin-top: 10px;" class="table-responsive">
                <table class="table table-hover table-bordered" id="dt_ob_listcpte_setting">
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
                            <th class="ar">
                                <?php echo $this->lang->line('debit'); ?>
                            </th>
                            <th class="ar">
                                <?php echo $this->lang->line('credit'); ?>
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
                                    <td style="width: 25%; ">
                                        <?php echo $row->numero; ?>
                                    </td>
                                    <td style="width: 35%; ">
                                        <?php echo $row->intitule; ?>
                                    </td>
                                    <td style="width: 20%; ">
                                        <input type="hidden" name="compte[]" value="<?php echo $row->id ?>" />
                                        <input onchange="clear_debit_or_credit(this, '.credit')" type="text" name="debit[]" class="ar debit" value="<?php echo $row->debit ?>" />
                                    </td>
                                    <td style="width: 20%; ">
                                        <input onchange="clear_debit_or_credit(this, '.debit')" type="text" name="credit[]" class="ar credit" value="<?php echo $row->credit ?>" />
                                    </td>
                                </tr>
                                <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </form>
    </div>
    <div class="panel-footer ar">
        <button type="button" onclick="conf_save_ob()" class="btn btn-primary"><?php echo $this->lang->line('save'); ?></button>
    </div>
</div> <!-- Main content end -->

<script type="text/javascript">
    jQuery(document).ready(function ($) {
        var oTable = $("#dt_ob_listcpte_setting").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                        echo $this->session->userdata('language');
                        ;
                        ?>.js"},
                "iDisplayLength": 10000000,
                "aLengthMenu": [10000000, 100000000],
                "sPaginationType": "full_numbers"
            });
    });
    skipreadyfunction = true;
    
    function clear_debit_or_credit(me, fld){
        $(me).parents('tr').find(fld).val('0')
    }
    
    function conf_save_ob() {
        confirmbox('save_ob()');
    }

    function save_ob() {
        var myform = $("#frm_ob");
        wait();
        try {
            $.ajax({
                url: "<?php echo base_url(); ?>comptabilite/solde_ouverture_save",
                type: "post",
                async: false,
                data: new FormData(myform[0]),
                processData: false,
                contentType: false,
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        ajaxview('<?php echo base_url(); ?>comptabilite/solde_ouverture_setting');
                    } else {
                        notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            alert(err);
            unwait();
        }
    }

</script>

