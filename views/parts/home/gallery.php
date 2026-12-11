<?php if (!empty($booking)): ?>
    <section id="contact-us" class="section booking">
        <div class="container">
            <div class="booking__card">
                <div class="booking__intro">
                    <p class="eyebrow">Reservations</p>
                    <h2 class="section-title"><?= e($booking['title'] ?? 'Book a table') ?></h2>
                    <p class="section-lead"><?= e($booking['description'] ?? '') ?></p>
                </div>
                <form id="bookingForm" class="booking__form" action="<?= url('/') ?>" method="POST">
                    <?= csrfField() ?>
                    <input type="hidden" name="type" value="create_reservation">
                    <div class="field">
                        <label for="inputName">Name</label>
                        <input type="text" class="form-control" id="inputName" name="name" placeholder="Your name" autocomplete="name" required>
                    </div>
                    <div class="field">
                        <label for="inputEmail">Email</label>
                        <input type="email" class="form-control" id="inputEmail" name="email" placeholder="you@example.com" autocomplete="email" required>
                    </div>
                    <div class="field">
                        <label for="inputPhone">Phone</label>
                        <input type="tel" class="form-control" id="inputPhone" name="phone" placeholder="+1 555 0142" pattern="[0-9 +\(\)\-]{7,20}" autocomplete="tel" required>
                    </div>
                    <div class="field">
                        <label for="inputDate"><?= e($booking['fields']['date'] ?? 'Date') ?></label>
                        <input type="date" class="form-control" id="inputDate" name="date" required
                               min="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d', strtotime('+6 months')) ?>">
                    </div>
                    <div class="field">
                        <label for="inputStartTimeHour"><?= e($booking['fields']['time'] ?? 'Time') ?></label>
                        <div class="field__time">
                            <select class="form-select" id="inputStartTimeHour" name="startHour" aria-label="Hour" required>
                                <option value="" disabled selected>Hour</option>
                                <?php foreach (range(8, 21) as $hour): ?>
                                    <option value="<?= sprintf('%02d', $hour) ?>"><?= sprintf('%02d', $hour) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span aria-hidden="true">:</span>
                            <select class="form-select" id="inputStartTimeMinute" name="startMinute" aria-label="Minutes" required>
                                <option value="" disabled selected>Min</option>
                                <option value="00">00</option>
                                <option value="30">30</option>
                            </select>
                        </div>
                    </div>
                    <div class="field">
                        <label for="inputPeople"><?= e($booking['fields']['people'] ?? 'Guests') ?></label>
                        <input type="number" class="form-control" id="inputPeople" name="number" min="1" max="20" placeholder="2" required>
                    </div>
                    <div class="booking__submit">
                        <button class="btn btn--primary" type="submit"><?= e($booking['button'] ?? 'Book a table') ?></button>
                        <p class="form-note">Requests appear in the staff dashboard. Demo site: no email is sent.</p>
                    </div>
                </form>
            </div>
        </div>
    </section>
<?php endif;
if (!empty($gallery)): ?>
    <section id="gallery" class="section gallery">
        <div class="container">
            <div class="section-head">
                <h2 class="section-title">From our kitchen</h2>
            </div>
            <div class="gallery__grid">
                <?php foreach (array_values($gallery) as $row) : ?>
                    <figure class="gallery__item">
                        <picture>
                            <?php showImageSrc($row['image_type'], $row['source']) ?>
                            <img src="<?= e(IMAGES_URI . $row['source']['mobile']) ?>"
                                 alt="<?= e($row['alt'] ?? '') ?>" loading="lazy">
                        </picture>
                    </figure>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
