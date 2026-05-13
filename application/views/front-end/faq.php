<section class="faq-section section" id="faqs" aria-labelledby="faq-title">
    <h2 id="faq-title">Câu hỏi thường gặp - FAQs</h2>
    <dl class="faq-list">
    <?php 
    $index = 0;
    foreach($questions as $question) {
        $index++;
        $questionId = 'faq-question-' . $index;
        $answerId = 'faq-answer-' . $index;
    ?>
    <div class="faq-section-content">
        <dt class="faq-section-content">
            <button type="button" class="faq-section-content-item" aria-expanded="false" aria-controls="<?=$answerId?>" id="<?=$questionId?>">
                <span class="faq-question-wrapper">
                    <span class="marker-icon" aria-hidden="true"></span>
                    <span class="question-text">
                        <?=$question['question']?>
                    </span>
                </span>
                <span class="chevron-icon" aria-hidden="true">
                    <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="33"
                            height="33"
                            viewBox="0 0 33 33"
                            fill="none"
                    >
                        <path
                                d="M17.325 16.5L11 10.175L12.925 8.25L21.175 16.5L12.925 24.75L11 22.825L17.325 16.5Z"
                                fill="white"
                        />
                    </svg>
                </span>
            </button>
        </dt>
        <?php if(!empty($question['answer'])) { ?>
        <dd id="<?=$answerId?>" class="faq-answer-explain hidden" role="region" aria-labelledby="<?=$questionId?>">
             <?=$question['answer']?>
        </dd>
        <?php } ?>
    </div>
    <?php } ?>
    </dl>
</section>
<style>
.faq-section-content-item {
    width: 100%;
    border: none;
    padding: 0;
    text-align: left;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.faq-question-wrapper {
    display: flex;
    align-items: center;
    flex: 1;
}
.faq-list {
    margin: 0;
    padding: 0;
}
.faq-list dt {
    margin: 0;
}
.faq-list dd {
    margin: 0;
}
.faq-section-content-item[aria-expanded="true"] .chevron-icon {
    transform: rotate(90deg);
    transition: transform 0.3s ease;
}
.faq-section-content-item[aria-expanded="false"] .chevron-icon {
    transform: rotate(0deg);
    transition: transform 0.3s ease;
}
.faq-answer-explain {
  transition: all 0.3s ease;
  max-height: 1000px;
  overflow: hidden;
}
.faq-answer-explain.hidden {
  max-height: 0;
  opacity: 0;
  visibility: hidden;
}

</style>
<script>
    $(".faq-section-content-item").click(function () {
        const $button = $(this);
        const isExpanded = $button.attr("aria-expanded") === "true";
        const answerId = $button.attr("aria-controls");
        const $answer = $("#" + answerId);

        // Toggle aria-expanded
        $button.attr("aria-expanded", !isExpanded);

        // Toggle answer visibility
        $answer.toggleClass("hidden");
    });
    
    // Keyboard navigation support
    $(".faq-section-content-item").keydown(function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            $(this).click();
        }
    });
</script>
