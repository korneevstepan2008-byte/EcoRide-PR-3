<?php

/* @var $this yii\web\View */

$this->title = 'My Yii Application';
?>
    <main>
        <section class="hero" id="home">
            <div class="hero-copy"><small class="eyebrow">● ПРИРОДА БЛИЖЕ, ЧЕМ КАЖЕТСЯ</small>
                <h1>Почувствуй<br>свободу <em>движения.</em></h1>
                <p>Открой новые маршруты на электровелосипеде. Больше впечатлений, меньше усилий и никакого вреда
                    природе.</p>
                <div class="actions"><?= \yii\helpers\Html::a('Арендовать электровелосипед ↗', ['/rental/create'], ['class' => 'btn pulse-button']) ?><a class="plain-link"
                        href="#routes">Исследовать маршруты →</a></div>
                <div class="stats">
                    <div><b>до 80 км</b><span>запас хода</span></div>
                    <div><b>15+</b><span>эко-маршрутов</span></div>
                    <div><b>0%</b><span>вредных выбросов</span></div>
                </div>
            </div>
            <div class="hero-photo"></div>
        </section>
        <section class="section intro"><small class="kicker">ПОЧЕМУ ECORIDE</small>
            <div class="intro-grid">
                <h2>Город остаётся<br>позади. <em>Природа —</em><br>впереди.</h2>
                <p>Мы создаём простой способ выбраться из привычного ритма. Выбирай электровелосипед, находи красивую
                    тропу и отправляйся навстречу новым впечатлениям.</p>
            </div>
            <div class="benefits">
                <article><b>↗</b>
                    <h3>Легко ехать</h3>
                    <p>Электропривод помогает на подъёмах и длинных дистанциях.</p>
                </article>
                <article><b>♧</b>
                    <h3>Ближе к природе</h3>
                    <p>Продуманные маршруты проходят через парки и живописные места.</p>
                </article>
                <article><b>⌁</b>
                    <h3>Всё просто</h3>
                    <p>Выбери велосипед, забронируй время и отправляйся в путь.</p>
                </article>
            </div>
        </section>
        <section class="bike-section" id="bikes">
            <div class="section">
                <div class="section-head">
                    <div><small class="kicker">ТВОЙ ВЕЛОСИПЕД</small>
                        <h2>Выбирай свой <em>ритм.</em></h2>
                    </div><a class="plain-link" href="#contacts">Все модели →</a>
                </div>
                <div class="bike-grid">
                    <article class="bike-card">
                        <div class="bike-img bike1"><label>ХИТ</label></div>
                        <div class="bike-info">
                            <div>
                                <h3>Forest Explorer</h3>
                                <p>Универсальный · 500W</p>
                            </div><b>1 200 ₽<small>/ час</small></b>
                        </div><a class="card-link" href="#contacts">Подробнее <span>↗</span></a>
                    </article>
                    <article class="bike-card">
                        <div class="bike-img bike2"><label>КОМФОРТ</label></div>
                        <div class="bike-info">
                            <div>
                                <h3>Urban Breeze</h3>
                                <p>Городской · 350W</p>
                            </div><b>900 ₽<small>/ час</small></b>
                        </div><a class="card-link" href="#contacts">Подробнее <span>↗</span></a>
                    </article>
                    <article class="bike-card">
                        <div class="bike-img bike3"><label>ДЛЯ ПРИКЛЮЧЕНИЙ</label></div>
                        <div class="bike-info">
                            <div>
                                <h3>Trail Master</h3>
                                <p>Горный · 750W</p>
                            </div><b>1 500 ₽<small>/ час</small></b>
                        </div><a class="card-link" href="#contacts">Подробнее <span>↗</span></a>
                    </article>
                </div>
            </div>
        </section>
        <section class="section" id="routes">
            <div class="section-head">
                <div><small class="kicker">ВДОХНОВЛЯЮЩИЕ МЕСТА</small>
                    <h2>Маршруты для <em>открытий.</em></h2>
                </div>
                <p class="muted">Каждая дорога — маленькое приключение. Выбирай направление и наслаждайся поездкой.</p>
            </div>
            <div class="route-grid">
                <article class="route forest">
                    <div><small>01 · ЛЁГКИЙ</small>
                        <h3>Лесная тишина</h3>
                        <p>12 км · около 1,5 часов</p>
                    </div>
                </article>
                <article class="route lake">
                    <div><small>02 · СРЕДНИЙ</small>
                        <h3>Берег озера</h3>
                        <p>18 км · около 2 часов</p>
                    </div>
                </article>
                <article class="route field">
                    <div><small>03 · ЛЁГКИЙ</small>
                        <h3>Зелёные просторы</h3>
                        <p>9 км · около 1 часа</p>
                    </div>
                </article>
            </div>
        </section>
        <section class="how" id="how">
            <div class="section how-grid">
                <div><small class="kicker">ВСЁ ПРОСТО</small>
                    <h2>Три шага до<br><em>приключения.</em></h2>
                    <p>Никаких сложностей. Только ты, велосипед и дорога.</p>
                </div>
                <div class="steps">
                    <article><b>01</b>
                        <div>
                            <h3>Выбери велосипед</h3>
                            <p>Подбери модель под свой маршрут и стиль поездки.</p>
                        </div>
                    </article>
                    <article><b>02</b>
                        <div>
                            <h3>Забронируй время</h3>
                            <p>Свяжись с нами и согласуй удобное время аренды.</p>
                        </div>
                    </article>
                    <article><b>03</b>
                        <div>
                            <h3>Отправляйся в путь</h3>
                            <p>Забери велосипед, получи инструктаж и наслаждайся дорогой.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>
        <section class="section cta">
            <div><small class="kicker">ПОРА НА СВЕЖИЙ ВОЗДУХ</small>
                <h2>Твоя следующая история начинается <em>здесь.</em></h2>
                <p>Выбирай велосипед и открывай места, в которых ещё не бывал.</p><a class="btn"
                    href="#contacts">Забронировать поездку ↗</a>
            </div>
            <div class="cta-photo"></div>
        </section>
    </main>
