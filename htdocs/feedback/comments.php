<?php
session_start(); //

// Fallback localization check for login page or unauthenticated sessions
$locale = isset($_SESSION['locale']) ? $_SESSION['locale'] : 'en';
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest / Login Screen';
$src_page = isset($_REQUEST['src']) ? htmlspecialchars($_REQUEST['src']) : 'Unknown Page';
?>
<!DOCTYPE html>
<html lang="<?php echo ($locale === 'fr') ? 'fr' : 'en'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ($locale === 'fr') ? 'Commentaires' : 'Comments'; ?></title>
    
    <style type="text/css">
        body {
            font-family: "Segoe UI", Tahoma, Arial, sans-serif;
            background-color: #ffffff;
            color: #2c3e50;
            margin: 0;
            padding: 20px;
        }

        .comment-card {
            max-width: 480px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e1e8ed;
            border-radius: 8px;
            padding: 24px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .comment-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #1a252f;
        }

        .comment-desc {
            font-size: 13px;
            color: #7f8c8d;
            margin-bottom: 16px;
            line-height: 1.4;
        }

        textarea {
            width: 100%;
            height: 110px;
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-family: inherit;
            font-size: 14px;
            box-sizing: border-box;
            resize: vertical;
            transition: border-color 0.2s ease;
        }

        textarea:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.15);
        }

        .btn-submit {
            background-color: #3498db;
            color: #ffffff;
            border: none;
            padding: 10px 18px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 14px;
            transition: background-color 0.2s ease;
        }

        .btn-submit:hover {
            background-color: #2980b9;
        }

        .btn-submit:disabled {
            background-color: #bdc3c7;
            cursor: not-allowed;
        }

        #comment_sent {
            margin-top: 14px;
            padding: 10px;
            border-radius: 6px;
            font-size: 13px;
            display: none;
        }

        .success-msg {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .spinner {
            display: inline-block;
            margin-left: 10px;
            font-size: 13px;
            color: #7f8c8d;
        }
    </style>

    <!-- Include jQuery fallback if not already loaded in parent page -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script type="text/javascript">
    function post_comment() {
        var commentVal = $.trim($('#comments_tarea').val());
        
        if (commentVal === '') {
            alert("<?php echo ($locale === 'fr') ? 'Veuillez saisir un commentaire.' : 'Please enter a comment before submitting.'; ?>");
            return;
        }

        $('#post_comment_button').prop('disabled', true);
        $('#comments_progress_bar').show();

        var curr_page = '<?php echo $src_page; ?>';
        var username = '<?php echo $username; ?>';

        $.ajax({
            type: 'POST',
            url: 'ajax/comments_backend.php',
            data: {
                comment: commentVal,
                page: curr_page,
                user: username
            },
            success: function(data) {
                $('#comments_tarea').prop('disabled', true);
                $('#post_comment_button').hide();
                $('#comments_progress_bar').hide();
                
                $('#comment_sent')
                    .addClass('success-msg')
                    .html(data ? data : "<?php echo ($locale === 'fr') ? 'Merci pour vos commentaires !' : 'Thank you for your feedback!'; ?>")
                    .fadeIn();
            },
            error: function() {
                $('#post_comment_button').prop('disabled', false);
                $('#comments_progress_bar').hide();
                alert("<?php echo ($locale === 'fr') ? 'Erreur lors de l\'envoi.' : 'An error occurred while submitting feedback.'; ?>");
            }
        });
    }
    </script>
</head>
<body>

<div class="comment-card">
    <div class="comment-title">
        <?php echo ($locale === 'fr') ? 'Commentaires & Suggestions' : 'Comments & Suggestions'; ?>
    </div>
    
    <div class="comment-desc">
        <?php 
        if ($locale === 'fr') {
            echo "Vos commentaires et suggestions sont extrêmement précieux pour nous. S'il vous plaît utiliser la case ci-dessous pour nous envoyer vos commentaires.";
        } else {
            echo "Your comments and suggestions are extremely valuable to us. Please use the box below to send us feedback.";
        }
        ?>
    </div>

    <form id="message" name="message" onsubmit="return false;">
        <textarea name="tarea" id="comments_tarea" placeholder="<?php echo ($locale === 'fr') ? 'Écrivez votre message ici...' : 'Type your message here...'; ?>"></textarea>
        
        <div>
            <button id="post_comment_button" type="button" class="btn-submit" onclick="post_comment();">
                <?php echo ($locale === 'fr') ? 'Envoyer' : 'Submit'; ?>
            </button>
            
            <span id="comments_progress_bar" class="spinner" style="display:none;">
                <?php echo ($locale === 'fr') ? 'Envoi en cours...' : 'Submitting...'; ?>
            </span>
        </div>

        <div id="comment_sent"></div>
    </form>
</div>

</body>
</html>