<html>
	<head>
		<title>PURI Password Reset Request</title>
		<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
	</head>
	<body style="margin-top: 0; margin-bottom: 0; padding-top: 0; padding-bottom: 0; width: 100%; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; background-color:'#f0f0f0'">
		<table border="0" cellpadding="0" cellspacing="0" width="100%" style="width:100%;max-width:100%; font-family:'Poppins',Arial,Helvetica,sans-serif;font-size:16px;line-height:26px;font-style:normal;">
			<tr>
				<td>
					<h2>Dear {{ $userName }},</h2>
				</td>
			</tr>

			<tr>
				<td>
					There was recently a request to change the password for your account. If you requested this password change, please click on the following link to reset your password:
					</td>
			</tr>

			<tr>
				<td height="80">
					<a href="{{ $shortLink }}" style="text-transform: uppercase; text-decoration: none; background-color: #1c7d32; color: #FFF; padding: 8px 15px; border-radius: 5px;">Click here to set new password</a>
				</td>
			</tr>

			<tr>
				<td>
					If you did not make this request, you can ignore this message and your password will remain the same, or you can login to PURI and change your email at anytime.

					If you have questions or require assistance, please raise a support ticket at <a href="https://www.puriapp.com" target="_blank" style="text-decoration: none; color: #000">www.puriapp.com</a>
				</td>
			</tr>

			<tr>
				<td height="80">
					<table border="0" cellpadding="0" cellspacing="0">
						<tr>
							<td>
								Kind Regards,
							</td>
						</tr>
						<tr>
							<td>
								PURI Team
							</td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
	</body>
</html>


