/**
 * Validate and submit a new comment form.
 */
$("#new-comment-form").validate({
    rules: {
        student_user_id: "required",
        part_size: "required",
        memorization_type: "required",
        mistakes_count: "required",
        fluency_rating: "required",
        overall_rating: "required",
        comment: "required"
    },
    submitHandler: function(form) {
        AS.Http.submit(form, {
            action: "postComment",
	    info: {
		    student_user_id: form['student_user_id'].value,
		    part_size: form['part_size'].value,
		    memorization_type: form['memorization_type'].value,
		    mistakes_count: form['mistakes_count'].value,
		    fluency_rating: form['fluency_rating'].value,
		    overall_rating: form['overall_rating'].value,
		    comment: form['comment'].value

	    }
        }, function (response) {
		AS.Util.displaySuccessMessage($(form), 'تم أضافة تقييم بنجاح');
		console.log(response);
		if($("#comment-list figure").length >= 7) {
			$("#comment-list figure").last().remove();
		}

		$("#comment-list").prepend(buildNewCommentElement(response));
        });
    }
});

/**
 * Build a new comment HTML from a response received from the server.
 * @param response
 * @returns {jQuery|HTMLElement}
 */
function buildNewCommentElement(response) {
    var html  = "<figure class='mb-4 border-start ps-3'>";
        html += "   <blockquote class='blockquote pt-2 pb-2'>";
        html += "       <p>"+response.comment+"</p>";
        html += "   </blockquote>";
        html += "   <figcaption class='blockquote-footer'>";
        html += "       <strong>" + response.user + "</strong>";
        html += "       <em>" + $_lang.at + " " + response.postTime + "</em>";
        html += "   </figcaption>";
        html += "</figure>";

    return $(html);
}
