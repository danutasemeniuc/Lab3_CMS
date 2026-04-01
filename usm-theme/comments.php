<?php
if (post_password_required()) {
    echo '<p style="font-family:var(--font-body);color:var(--col-stone);font-style:italic;">' .
         esc_html__('Comentariile sunt protejate cu parolă.', 'moldova-pitoreasca') . '</p>';
    return;
}
?>

<?php if (have_comments()) : ?>

    <h2 class="comments-title">
        <?php
        printf(
            _nx('%1$s comentariu', '%1$s comentarii', get_comments_number(), 'comments title', 'moldova-pitoreasca'),
            number_format_i18n(get_comments_number())
        );
        ?>
    </h2>

    <?php if (get_comment_pages_count() > 1 && get_option('page_comments')) : ?>
    <nav style="display:flex;justify-content:space-between;margin-bottom:1.5rem;font-family:var(--font-ui);font-size:0.72rem;">
        <?php previous_comments_link(esc_html__('← Comentarii mai vechi', 'moldova-pitoreasca')); ?>
        <?php next_comments_link(esc_html__('Comentarii mai noi →', 'moldova-pitoreasca')); ?>
    </nav>
    <?php endif; ?>

    <ol class="comment-list">
        <?php
        wp_list_comments([
            'style'       => 'ol',
            'short_ping'  => true,
            'avatar_size' => 44,
            'callback'    => 'moldp_comment_template',
        ]);
        ?>
    </ol>

<?php elseif (!comments_open()) : ?>
    <p style="font-family:var(--font-body);color:var(--col-stone);font-style:italic;">
        <?php esc_html_e('Comentariile sunt închise pentru acest articol.', 'moldova-pitoreasca'); ?>
    </p>
<?php endif; ?>

<?php
// FORMULAR COMENTARII
if (comments_open()) :
    $commenter = wp_get_current_commenter();
?>
<div class="comment-form-wrapper" style="margin-top:<?php echo have_comments() ? '2rem' : '0'; ?>;">
    <h3 class="comment-form-title"><?php esc_html_e('Lasă un comentariu', 'moldova-pitoreasca'); ?></h3>
    <p style="font-family:var(--font-body);font-size:0.9rem;color:var(--col-stone);margin-bottom:1.5rem;">
        <?php esc_html_e('Ai vizitat acest loc? Împărtășește-ți experiența cu comunitatea noastră!', 'moldova-pitoreasca'); ?>
    </p>

    <?php
    comment_form([
        'class_container'    => 'comment-form',
        'title_reply'        => '',
        'title_reply_to'     => esc_html__('Răspunzi lui %s', 'moldova-pitoreasca'),
        'cancel_reply_link'  => esc_html__('Anulează', 'moldova-pitoreasca'),
        'label_submit'       => esc_html__('Trimite comentariul →', 'moldova-pitoreasca'),
        'class_submit'       => 'btn-wine',
        'comment_field'      =>
            '<div>' .
            '<label for="comment" style="display:block;font-family:var(--font-ui);font-size:0.68rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--col-wine);margin-bottom:0.4rem;">' .
            esc_html__('Comentariul tău *', 'moldova-pitoreasca') . '</label>' .
            '<textarea id="comment" name="comment" rows="5" required placeholder="' .
            esc_attr__('Povestește-ne despre experiența ta la acest loc...', 'moldova-pitoreasca') . '"></textarea></div>',
        'fields' => [
            'author' =>
                '<div class="comment-form-grid">' .
                '<div><label for="author" style="display:block;font-family:var(--font-ui);font-size:0.68rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--col-wine);margin-bottom:0.4rem;">' .
                esc_html__('Nume *', 'moldova-pitoreasca') . '</label>' .
                '<input id="author" name="author" type="text" value="' . esc_attr($commenter['comment_author']) . '" required placeholder="' . esc_attr__('Prenume Nume', 'moldova-pitoreasca') . '"></div>',
            'email' =>
                '<div><label for="email" style="display:block;font-family:var(--font-ui);font-size:0.68rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--col-wine);margin-bottom:0.4rem;">' .
                esc_html__('Email *', 'moldova-pitoreasca') . '</label>' .
                '<input id="email" name="email" type="email" value="' . esc_attr($commenter['comment_author_email']) . '" required placeholder="email@exemplu.com"></div></div>',
        ],
    ]);
    ?>
</div>
<?php endif; ?>

<?php
// Funcție callback comentariu individual
if (!function_exists('moldp_comment_template')) :
function moldp_comment_template($comment, $args, $depth) {
    $tag = ('div' === $args['style']) ? 'div' : 'li';
    ?>
    <<?php echo $tag; ?> id="comment-<?php comment_ID(); ?>" <?php comment_class('comment', $comment); ?>>
        <article>
            <div class="comment-header">
                <div class="comment-avatar">
                    <?php echo get_avatar($comment, 44); ?>
                </div>
                <div>
                    <p class="comment-author-name"><?php comment_author_link($comment); ?></p>
                    <p class="comment-date">
                        <a href="<?php echo esc_url(get_comment_link($comment)); ?>" style="color:inherit;">
                            <?php printf(esc_html__('%1$s la %2$s', 'moldova-pitoreasca'), get_comment_date('', $comment), get_comment_time()); ?>
                        </a>
                        <?php edit_comment_link(esc_html__(' · Editează', 'moldova-pitoreasca'), '', ''); ?>
                    </p>
                </div>
            </div>

            <?php if ('0' == $comment->comment_approved) : ?>
                <p style="font-family:var(--font-ui);font-size:0.72rem;color:var(--col-gold);background:rgba(200,146,42,0.08);padding:0.5rem 0.75rem;border-radius:2px;margin-bottom:0.75rem;">
                    <?php esc_html_e('⏳ Comentariul tău este în așteptarea moderării.', 'moldova-pitoreasca'); ?>
                </p>
            <?php endif; ?>

            <div class="comment-body">
                <?php comment_text(); ?>
            </div>

            <div style="padding-left:56px;margin-top:0.5rem;">
                <?php
                comment_reply_link(array_merge($args, [
                    'add_below' => 'div-comment',
                    'depth'     => $depth,
                    'max_depth' => $args['max_depth'],
                    'before'    => '<span style="font-family:var(--font-ui);font-size:0.68rem;color:var(--col-wine);">',
                    'after'     => '</span>',
                ]));
                ?>
            </div>
        </article>
    <?php
}
endif;
?>
