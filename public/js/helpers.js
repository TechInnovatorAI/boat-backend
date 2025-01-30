export function setTime(time) {
	const secondsTime = new Date(+time);

	const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun","Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
	const year = secondsTime.getFullYear();

  let currentHours = secondsTime.getHours();
  currentHours = ("0" + currentHours).slice(-2);

  let currentMinutes = secondsTime.getMinutes();
  currentMinutes = ("0" + currentMinutes).slice(-2);

  let currentSeconds = secondsTime.getSeconds();
  currentSeconds = ("0" + currentSeconds).slice(-2);

	return secondsTime.getUTCDate() + ' ' + monthNames[secondsTime.getMonth()] + ' ' + year + ' ' + currentHours + ':' + currentMinutes + ':' + currentSeconds;
} 