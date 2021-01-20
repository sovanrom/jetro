<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<style>
    .table td:first-child {
        font-weight: bold;
    }

    label {
        margin-right: 10px;
    }
</style>

<div class="hpanel">
    <div class="panel-heading">
        <div class="confirm-div alert alert-info"></div>
        <div class="panel-body">
            <?php
            if (!empty($p)) {
           ?>
                <form id="fmeditgroupperission" action="<?php echo $id?>" method="post" class="form-horizontal" enctype="multipart/form-data">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-striped reports-table">

                        <thead>
                        <tr>
                            <th colspan="6"
                                class="text-center"><?php echo $group->definition . ' ( ' . $group->name . ' ) ' . 'group_permissions' ?></th>
                        </tr>
                        <tr>
                            <th rowspan="2" class="text-center"><?php echo 'Module name' ?>
                            </th>
                            <th colspan="5" class="text-center"><?php echo 'Permissions' ?></th>
                        </tr>
                        <tr>
                            <th class="text-center"><?php echo 'View' ?></th>
                            <th class="text-center"><?php echo 'Add' ?></th>
                            <th class="text-center"><?php echo 'Edit' ?></th>
                            <th class="text-center"><?php echo 'Pay' ?></th>
                            <th class="text-center"><?php echo 'Print' ?></th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td><?php echo 'building' ?></td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="building-index" <?php echo $p->{'building-index'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="building-add" <?php echo $p->{'building-add'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="building-edit" <?php echo $p->{'building-edit'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">

                            </td>
                            <td class="text-center">

                            </td>
                        </tr>
                        <tr>
                            <td><?php echo 'staying' ?></td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="staying-index" <?php echo $p->{'staying-index'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="staying-add" <?php echo $p->{'staying-add'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="staying-edit" <?php echo $p->{'staying-edit'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">

                            </td>
                            <td class="text-center">

                            </td>
                        </tr>
                        <tr>
                            <td><?php echo 'floor' ?></td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="floor-index" <?php echo $p->{'floor-index'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="floor-add" <?php echo $p->{'floor-add'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="floor-edit" <?php echo $p->{'floor-edit'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">

                            </td>
                            <td class="text-center">

                            </td>
                        </tr>
                        <tr>
                            <td><?php echo 'room' ?></td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="room-index" <?php echo $p->{'room-index'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="room-add" <?php echo $p->{'room-add'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="room-edit" <?php echo $p->{'room-edit'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">

                            </td>
                            <td class="text-center">

                            </td>
                        </tr>
                        <tr>
                            <td><?php echo 'usage' ?></td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="usage-index" <?php echo $p->{'usage-index'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="usage-add" <?php echo $p->{'usage-add'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="usage-edit" <?php echo $p->{'usage-edit'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">

                            </td>
                            <td class="text-center">

                            </td>
                        </tr>
                        <tr>
                            <td><?php echo 'type' ?></td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="type-index" <?php echo $p->{'type-index'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="type-add" <?php echo $p->{'type-add'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="type-edit" <?php echo $p->{'type-edit'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">

                            </td>
                            <td class="text-center">

                            </td>
                        </tr>
                        <tr>
                            <td><?php echo 'price' ?></td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="price-index" <?php echo $p->{'price-index'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="price-add" <?php echo $p->{'price-add'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="price-edit" <?php echo $p->{'price-edit'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">

                            </td>
                            <td class="text-center">

                            </td>
                        </tr>
                        <tr>
                            <td><?php echo 'rate' ?></td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="rate-index" <?php echo $p->{'rate-index'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="rate-add" <?php echo $p->{'rate-add'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="rate-edit" <?php echo $p->{'rate-edit'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">

                            </td>
                            <td class="text-center">

                            </td>
                        </tr>


                        <tr>
                            <td><?php echo 'room_payment' ?></td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="room_payment-index" <?php echo $p->{'room_payment-index'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="room_payment-add" <?php echo $p->{'room_payment-add'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="room_payment-edit" <?php echo $p->{'room_payment-edit'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">

                            </td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="room_payment-print" <?php echo $p->{'room_payment-print'} ? 'checked' : ''; ?>>
                            </td>
                        </tr>

                        <tr>
                            <td><?php echo 'payment_transaction' ?></td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="payment_transaction-index" <?php echo $p->{'payment_transaction-index'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">
                            </td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="payment_transaction-edit" <?php echo $p->{'payment_transaction-edit'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="payment_transaction-pay" <?php echo $p->{'payment_transaction-pay'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="payment_transaction-print" <?php echo $p->{'payment_transaction-print'} ? 'checked' : ''; ?>>
                            </td>
                        </tr>

                        <tr>
                            <td><?php echo 'reservation' ?></td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="reservation-index" <?php echo $p->{'reservation-index'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="reservation-add" <?php echo $p->{'reservation-add'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="reservation-edit" <?php echo $p->{'reservation-edit'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">

                            </td>
                            <td class="text-center">

                            </td>
                        </tr>

                        <tr>
                            <td><?php echo 'user' ?></td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="user-index" <?php echo $p->{'user-index'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="user-add" <?php echo $p->{'user-add'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="user-edit" <?php echo $p->{'user-edit'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">

                            </td>
                            <td class="text-center">

                            </td>
                        </tr>

                        <tr>
                            <td><?php echo 'permission' ?></td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="permission-index" <?php echo $p->{'permission-index'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">

                            </td>
                            <td class="text-center">
                                <input type="checkbox" value="1" class="checkbox" name="permission-edit" <?php echo $p->{'permission-edit'} ? 'checked' : ''; ?>>
                            </td>
                            <td class="text-center">

                            </td>
                            <td class="text-center">

                            </td>
                        </tr>

                        </tbody>
                    </table>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary pull-right"><?php echo 'Update'?></button>
                </div>

                </form>
                <br />
                <br />
                <br />
        <?php
            } else {
                echo 'group_x_allowed';
            }
        ?>

        </div>
    </div>
</div>

<script>
    // assumes you're using jQuery
    $(document).ready(function() {
        $('.confirm-div').hide();
        <?php if($this->session->flashdata('message')){ ?>
        $('.confirm-div').html('<?php echo $this->session->flashdata('message'); ?>').show();
        <?php } ?>
    });
</script>