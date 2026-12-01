<?php
// admin/footer.php
?>
    </div><script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/lang/summernote-ja-JP.min.js"></script>

    <script>
        // 現在のURLに基づいて、該当するドロップダウンを開いたままにする処理
        $(document).ready(function() {
            var currentUrl = window.location.href;
            
            // WorksまたはUploadページの場合、ドロップダウンを開く
            if(currentUrl.indexOf('works_list.php') > -1 || currentUrl.indexOf('upload.php') > -1) {
                $('#portfolioSubmenu').addClass('show');
                // 親のリンクスタイルをActive風にするなどの調整も可
                $('a[href="#portfolioSubmenu"]').css('color', '#fff');
            }
        });
    </script>
</body>
</html>