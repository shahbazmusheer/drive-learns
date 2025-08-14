<?php $__env->startSection('breadcrumb'); ?>
    <?php echo $__env->make('admin.partials.crumb',[
    'crumbs'=>[
            route('admin.dashboard')=>__('default.dashboard'),
            '#'=>__('default.articles')
        ]], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('search-form'); ?>
    <form class="form-inline mr-auto" method="get" action="<?php echo e(url('/admin/articles')); ?>">
        <ul class="navbar-nav mr-3">
            <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i class="fas fa-bars"></i></a></li>
            <li><a href="#" data-toggle="search" class="nav-link nav-link-lg d-sm-none"><i class="fas fa-search"></i></a></li>
        </ul>
        <div class="search-element">
            <input value="<?php echo e(request()->get('filter')); ?>"   name="filter" class="form-control" type="search" placeholder="<?php echo e(__lang('search')); ?>" aria-label="<?php echo e(__lang('search')); ?>" data-width="250">
            <button class="btn" type="submit"><i class="fas fa-search"></i></button>
        </div>
    </form>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('pageTitle',__('default.articles')); ?>
<?php $__env->startSection('innerTitle'); ?>
    <?php echo e(__('default.manage-articles')); ?> (<?php echo e($articles->count()); ?>)
    <?php if(Request::get('search')): ?>
        : <?php echo e(Request::get('search')); ?>

    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="container-fluid">
        <div class="row">


            <div class="col-md-12">
                <div >
                    <div  >
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('access','view_articles')): ?>
                        <a href="<?php echo e(url('/admin/articles/create')); ?>" class="btn btn-success btn-sm" title="<?php echo app('translator')->get('default.add-new'); ?>">
                            <i class="fa fa-plus" aria-hidden="true"></i> <?php echo app('translator')->get('default.add-new'); ?>
                        </a>
                        <?php endif; ?>



                        <br/>
                        <br/>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th><th><?php echo app('translator')->get('default.title'); ?></th><th><?php echo app('translator')->get('default.slug'); ?></th>
                                        <th><?php echo app('translator')->get('default.enabled'); ?></th>
                                        <th><?php echo e(__lang('mobile')); ?></th>
                                        <th><?php echo app('translator')->get('default.actions'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($loop->iteration + ( (Request::get('page',1)-1) *$perPage)); ?></td>
                                        <td><?php echo e($item->title); ?></td><td><?php echo e($item->slug); ?></td>
                                        <td><?php echo e($item->enabled==1? __('default.enabled'):__('default.disabled')); ?></td>
                                        <td>
                                            <?php echo e(boolToString($item->mobile)); ?>

                                        </td>
                                        <td>

                                            <div class="btn-group dropup">
                                                <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-cogs"></i> <?php echo app('translator')->get('default.actions'); ?>
                                                </button>
                                                <div class="dropdown-menu">

                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('access','view_articles')): ?>
                                                    <a class="dropdown-item" href="<?php echo e(url('/admin/articles/' . $item->id)); ?>"><i class="fa fa-eye" aria-hidden="true"></i> <?php echo app('translator')->get('default.view'); ?></a>
                                                    <?php endif; ?>
                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('access','edit_article')): ?>
                                                    <a class="dropdown-item" href="<?php echo e(url('/admin/articles/' . $item->id . '/edit')); ?>"><i class="fa fa-edit" aria-hidden="true"></i> <?php echo app('translator')->get('default.edit'); ?></a>
                                                    <?php endif; ?>
                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('access','delete_article')): ?>
                                                    <a class="dropdown-item" href="#"  onclick="$('#<?php echo e($item->id); ?>-article-form').submit()"><i class="fa fa-trash" aria-hidden="true"></i> <?php echo app('translator')->get('default.delete'); ?></a>
                                                        <?php endif; ?>

                                                    <div class="dropdown-divider"></div>
                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('access','view_articles')): ?>
                                                    <a target="_blank" class="dropdown-item" href="<?php echo e(url('/' . $item->slug)); ?>"><i class="fa fa-link"></i> <?php echo app('translator')->get('default.link'); ?></a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <form id="<?php echo e($item->id); ?>-article-form" onsubmit="return confirm('<?php echo app('translator')->get('default.confirm-delete'); ?>')" method="POST" action="<?php echo e(url('/admin/articles' . '/' . $item->id)); ?>" accept-charset="UTF-8" class="int_inlinedisp">
                                                <?php echo e(method_field('DELETE')); ?>

                                                <?php echo e(csrf_field()); ?>

                                            </form>


                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                            <div class="pagination-wrapper"> <?php echo clean( $articles->appends(['search' => Request::get('search')])->render() ); ?> </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\traineasy\codecanyon-19457888-traineasy-training-management-registration-system\Resources\views/admin/articles/index.blade.php ENDPATH**/ ?>