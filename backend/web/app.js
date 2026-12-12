'use strict';

const videoFile = document.querySelector('#videoFile');
const fileForm = document.querySelector('#fileForm');
	
if (videoFile) {
	videoFile.addEventListener('change', () => {
		fileForm.submit();
	});
}