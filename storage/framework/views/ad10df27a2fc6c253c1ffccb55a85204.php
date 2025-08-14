<?php $__env->startSection('page-title',$title); ?>
<?php $__env->startSection('inline-title',$title); ?>
<?php $__env->startSection('content'); ?>

    <section class="ftco-section bg-light">
        <div class="container">
            <div class="row">
                <div class="col-md-9">
                    <div class="row">

                        <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-md-6 col-lg-6 ftco-animate">
                                <div class="blog-entry">
                                    <a href="<?php echo e(route('blog.post',['blogPost'=>$post->id,'slug'=>safeUrl($post->title)])); ?>" class="block-20 d-flex align-items-end" <?php if(!empty($post->cover_photo)): ?> style="background-image: url('<?php echo e(asset($post->cover_photo)); ?>');" <?php endif; ?> >
                                        <div class="meta-date text-center p-2">
                                            <span class="day"><?php echo e(\Carbon\Carbon::parse($post->publish_date)->format('D')); ?></span>
                                            <span class="mos"><?php echo e(\Carbon\Carbon::parse($post->publish_date)->format('M')); ?></span>
                                            <span class="yr"><?php echo e(\Carbon\Carbon::parse($post->publish_date)->format('Y')); ?></span>
                                        </div>
                                    </a>
                                    <div class="text bg-white p-4">
                                        <h3 class="heading"><a href="<?php echo e(route('blog.post',['blogPost'=>$post->id,'slug'=>safeUrl($post->title)])); ?>"><?php echo e($post->title); ?></a></h3>
                                        <p><?php echo e(limitLength(strip_tags($post->content),100)); ?></p>
                                        <div class="d-flex align-items-center mt-4">
                                            <p class="mb-0"><a href="<?php echo e(route('blog.post',['blogPost'=>$post->id,'slug'=>safeUrl($post->title)])); ?>" class="btn btn-primary"><?php echo e(__lang('read-more')); ?> <span class="ion-ios-arrow-round-forward"></span></a></p>
                                            <p class="ml-auto mb-0">
                                                <?php if($post->admin): ?>
                                                 <small>  <a <?php if($post->admin->public == 1): ?>  href="<?php echo e(route('instructor',['admin'=>$post->admin_id])); ?>" <?php endif; ?> class="mr-2"><i class="fa fa-user"></i> <?php echo e($post->admin->user->name.' '.$post->admin->user->last_name); ?></a>
                                                    </small>   <?php endif; ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>



                    </div>

                    <nav class="blog-pagination justify-content-center d-flex">
                        <?php echo clean( $posts->appends(['q' => Request::get('q'),'category' => Request::get('category')])->render() ); ?>


                    </nav>
                </div>
                <div class="col-md-3">
                    <aside class="single_sidebar_widget search_widget">
                        <form method="get" action="<?php echo e(route('blog')); ?>">
                            <div class="form-group">
                                <div class="input-group mb-3">
                                    <input  name="q"  type="text" class="form-control" placeholder='<?php echo app('translator')->get('default.search'); ?>'
                                            onfocus="this.placeholder = ''"
                                            onblur="this.placeholder = '<?php echo app('translator')->get('default.search'); ?>'">

                                </div>
                            </div>
                        </form>
                    </aside>

                    <aside class="mt-4">

                        <ul class="list-group">
                            <li class="list-group-item active"><?php echo e(__lang('categories')); ?></li>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="list-group-item <?php if(request()->get('category') == $category->id): ?> active <?php endif; ?>"><a href="<?php echo e(route('blog')); ?>?category=<?php echo e($category->id); ?>"><?php echo e($category->name); ?></a></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </ul>


                    </aside>

                    <aside class="mt-4">

                        <div class="ftco-footer-widget mb-5">
                            <h4 class="ftco-heading-2"><?php echo e(__t('recent-posts')); ?></h4>
                            <?php $__currentLoopData = \App\BlogPost::whereDate('publish_date','<=',\Illuminate\Support\Carbon::now()->toDateTimeString())->where('enabled',1)->orderBy('publish_date','desc')->limit(5)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                <div class="block-21 mb-4 d-flex">
                                    <?php if(!empty($post->cover_photo)): ?>
                                        <a class="blog-img mr-4" style="background-image: url(<?php echo e(asset($post->cover_photo)); ?>);"></a>
                                    <?php endif; ?>
                                    <div class="text">
                                        <h3 class="heading"><a href="<?php echo e(route('blog.post',['blogPost'=>$post->id,'slug'=>safeUrl($post->title)])); ?>"><?php echo e($post->title); ?></a></h3>
                                        <div class="meta">
                                            <div><a href="#"><span class="icon-calendar"></span> <?php echo e(\Carbon\Carbon::parse($post->publish_date)->format('M d, Y')); ?></a></div>
                                            <?php if($post->admin): ?>
                                                <div><a <?php if($post->admin->public == 1): ?>  href="<?php echo e(route('instructor',['admin'=>$post->admin_id])); ?>" <?php endif; ?> ><span class="icon-person"></span> <?php echo e($post->admin->user->name.' '.$post->admin->user->last_name); ?></a></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </div>


                    </aside>

                </div>
            </div>

        </div>
    </section>



<?php $__env->stopSection(); ?>

<?php echo $__env->make(TLAYOUT, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\traineasy\codecanyon-19457888-traineasy-training-management-registration-system\public\templates/fox/views/site/blog/index.blade.php ENDPATH**/ ?>