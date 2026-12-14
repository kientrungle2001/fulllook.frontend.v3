<?php
function hasVideoValue($row, $i)
{
    if ($i == 0) {
        return $row['video'];
    } else {
        return $row['video' . $i];
    }
}

function getVideoSuffix($i)
{
    if ($i == 0) {
        return '';
    } else {
        return $i;
    }
}

$video_max = 0;
for ($i = 0; $i < 7; $i++) {
    if (hasVideoValue($row, $i)) {
        $video_max = $i;
    } else {
        break;
    }
}
$video_index = 0;
$video_suffix = '';
if (isset($_GET['video'])) {
    $video = intval($_GET['video']);
    if ($video > $video_max) {
        $video_index = 0;
    } else {
        $video_index = $video;
        $video_suffix = $video;
    }
}
?>
<h2 class="text-center mt-5"><?= $row['name'] ?></h2>

<div class="row mt-3">
    <div class="col-md-1">
        &nbsp;
    </div>
    <div class="col-md-5">
        <select class="form-select" onchange="selectVideo(this)">
            <option value="">Mục lục bài giảng</option>
            <?php for ($i = 0; $i <= $video_max; $i++): ?>
                <option <?= $video_index == $i ? 'selected' : '' ?> value="<?= $i ?>">
                    <?php echo @$row['video' . getVideoSuffix($i) . '_title'] ?>
                </option>
            <?php endfor; ?>
        </select>
    </div>
    <div class="col-md-5">
        <select class="form-select" onchange="selectLecture(this)">
            <option value="<?= e($row['alias']) ?>">Chọn Bài giảng khác</option>
            <?php foreach ($sections as $other): ?>
                <option value="<?= e(@$other['alias']) ?>" <?php if ($other['alias'] == $row['alias']): ?>selected="selected"
                    <?php endif; ?>>
                    <?php echo str_repeat('--', @$other['level'] ?? 0); ?>     <?php echo @$other['name'] ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-1">
        &nbsp;
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-1">
        &nbsp;
    </div>
    <div class="col-md-10">
        <?php $file = $row['id']; ?>
        <div id="video" class="video-wrapper">
            <video id="my-video<?= $video_suffix ?>" class="video-js vjs-16-9 vjs-big-play-centered" controls
                preload="auto" width="700" height="390"
                poster="http://pmtv4.tiengviettieuhoc.vn/<?php echo @$row['video' . $video_suffix . '_image']; ?>"
                data-setup='{"techOrder": ["html5", "flash"]}'>
                <source
                    src="http://pmtv4.tiengviettieuhoc.vn/videos/video-<?php echo $file ?><?= $video_index > 0 ? ('-' . $video_index) : '-0' ?>.mp4"
                    type="video/mp4">
            </video>
        </div>
    </div>
    <div class="col-md-1">
        &nbsp;
    </div>
</div>

<div class="row mt-3">

    <div class="col-md-5 offset-md-1">
        <select class="form-select" onchange="selectLecture(this)">
            <option value="<?= $row['alias'] ?>">Chọn Bài giảng khác</option>
            <?php foreach ($others as $other): ?>
                <option value="<?php echo @$other['alias'] ?>" <?php if ($other['alias'] == $row['alias']): ?>selected="selected" <?php endif; ?>>
                    <?php echo str_repeat('--', @$other['level'] ?? 0); ?>     <?php echo @$other['name'] ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3">
        <select class="form-select">
            <option value="">Chọn bài tập</option>
        </select>
    </div>
    <div class="col-md-2">
        Thời gian làm bài:<br />15 phút
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-10 offset-md-1">
        <img class="img-fluid" src="/assets/images/start.png">
    </div>
</div>

<script>
    function selectVideo(elem) {
        let video = elem.value;
        let params = new URLSearchParams();
        params.set('video', video);
        let url = '/<?= $row["alias"] ?>?' + params.toString();
        window.location = url;
    }

    function selectLecture(elem) {
        let url = '/' + elem.value;
        window.location = url;
    }
</script>