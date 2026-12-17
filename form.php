<?php require 'header.php'; ?>
<main>
    <h1><?= htmlspecialchars($heading) ?></h1>

    <?php foreach ($errors as $error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <form class="course-form" method="post" enctype="multipart/form-data">
        <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token']) ?>">

        <label for="title">Course title</label>
        <input id="title" name="title" maxlength="150" required
               value="<?= htmlspecialchars($title) ?>">

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4" maxlength="500"
                  required><?= htmlspecialchars($description) ?></textarea>

        <label for="level">Level</label>
        <select id="level" name="level">
            <option <?= $level === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
            <option <?= $level === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
            <option <?= $level === 'Advanced' ? 'selected' : '' ?>>Advanced</option>
        </select>

        <label for="weeks">Number of weeks</label>
        <input id="weeks" name="weeks" type="number" min="1" max="255" required
               value="<?= htmlspecialchars($weeks) ?>">

        <label for="file">Image (optional, JPG, PNG or WEBP up to 2 MB)</label>
        <?php if (!empty($course['image'])): ?>
            <img src="uploads/<?= rawurlencode($course['image']) ?>" alt="Current course">
            <p>Leave this empty to keep the picture.</p>
        <?php endif; ?>
        <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

        <p>
            <button type="submit"><?= htmlspecialchars($button) ?></button>
            <a href="index.php">Cancel</a>
        </p>
    </form>
</main>
</body>
</html>
