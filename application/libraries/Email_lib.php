<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Email_lib {
    
    private $CI;
    
    public function __construct() {
        $this->CI =& get_instance();
        $this->CI->load->library('email');
    }
    
    /**
     * Send OTP Email
     */
    public function sendOTP($email, $otp_code) {
        $subject = 'Your Zestta Login OTP';
        $body = $this->getOTPEmailTemplate($otp_code);
        
        return $this->queueEmail([
            'to_email' => $email,
            'subject' => $subject,
            'body' => $body,
            'type' => 'otp'
        ]);
    }
    
    /**
     * Send Account Activation Email
     */
    public function sendAccountActivation($email, $name, $activation_link) {
        $subject = 'Activate Your Zestta Account';
        $body = $this->getActivationEmailTemplate($name, $activation_link);
        
        return $this->queueEmail([
            'to_email' => $email,
            'subject' => $subject,
            'body' => $body,
            'type' => 'account_activation'
        ]);
    }
    
    /**
     * Send Wallet Transfer Email
     */
    public function sendWalletTransfer($email, $data) {
        $subject = 'Wallet Transfer Notification';
        $body = $this->getWalletTransferTemplate($data);
        
        return $this->queueEmail([
            'to_email' => $email,
            'subject' => $subject,
            'body' => $body,
            'type' => 'wallet_transfer'
        ]);
    }
    
    /**
     * Send Wallet Spend Email
     */
    public function sendWalletSpend($email, $data) {
        $subject = 'Wallet Spend Notification';
        $body = $this->getWalletSpendTemplate($data);
        
        return $this->queueEmail([
            'to_email' => $email,
            'subject' => $subject,
            'body' => $body,
            'type' => 'wallet_spend'
        ]);
    }
    
    /**
     * Send Approval Request Email
     */
    public function sendApprovalRequest($email, $data) {
        $subject = 'Approval Request - ' . $data['request_type'];
        $body = $this->getApprovalEmailTemplate($data);
        
        return $this->queueEmail([
            'to_email' => $email,
            'subject' => $subject,
            'body' => $body,
            'type' => 'approval_request'
        ]);
    }
    
    /**
     * Queue Email (Database Queue)
     */
    private function queueEmail($email_data) {
        return $this->CI->db->insert('email_queue', [
            'to_email' => $email_data['to_email'],
            'subject' => $email_data['subject'],
            'body' => $email_data['body'],
            'type' => $email_data['type'],
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    /**
     * Process Email Queue (Run via cron job)
     */
    public function processQueue($batch_size = 10) {
        $pending_emails = $this->CI->db
            ->where('status', 'pending')
            ->where('attempts <', 3)
            ->order_by('created_at', 'ASC')
            ->limit($batch_size)
            ->get('email_queue')
            ->result_array();
        
        $sent_count = 0;
        
        foreach ($pending_emails as $email) {
            if ($this->sendDirectEmail($email['to_email'], $email['subject'], $email['body'])) {
                $this->CI->db->where('id', $email['id'])->update('email_queue', [
                    'status' => 'sent',
                    'last_attempt_at' => date('Y-m-d H:i:s')
                ]);
                $sent_count++;
            } else {
                $this->CI->db->where('id', $email['id'])->update('email_queue', [
                    'attempts' => $email['attempts'] + 1,
                    'last_attempt_at' => date('Y-m-d H:i:s')
                ]);
            }
        }
        
        return $sent_count;
    }
    
    /**
     * Send Direct Email (SMTP)
     */
    private function sendDirectEmail($to, $subject, $body) {
        try {
            $this->CI->email->clear();
            $this->CI->email->from(SENDER_EMAIL, SENDER_NAME);
            $this->CI->email->to($to);
            $this->CI->email->subject($subject);
            $this->CI->email->message($body);
            
            return $this->CI->email->send();
        } catch (Exception $e) {
            log_message('error', 'Email send failed: ' . $e->getMessage());
            return FALSE;
        }
    }
    
    /**
     * Email Templates
     */
    
    private function getOTPEmailTemplate($otp_code) {
        return "
            <html>
            <body style='font-family: Arial, sans-serif; background-color: #f5f5f5; padding: 20px;'>
                <table style='max-width: 600px; margin: 0 auto; background-color: white; padding: 40px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);'>
                    <tr>
                        <td>
                            <h2 style='color: #667eea; margin-bottom: 20px;'>Your Zestta Login OTP</h2>
                            <p style='color: #666; margin-bottom: 20px; font-size: 16px;'>
                                Your One-Time Password (OTP) for Zestta Login is:
                            </p>
                            <div style='background-color: #f0f0f0; padding: 20px; text-align: center; margin: 20px 0; border-radius: 4px;'>
                                <h1 style='color: #667eea; letter-spacing: 5px; margin: 0;'>{$otp_code}</h1>
                            </div>
                            <p style='color: #999; font-size: 13px;'>This OTP is valid for 10 minutes. Do not share it with anyone.</p>
                            <hr style='border: none; border-top: 1px solid #eee; margin: 20px 0;'>
                            <p style='color: #999; font-size: 12px;'>If you didn't request this OTP, please ignore this email.</p>
                        </td>
                    </tr>
                </table>
            </body>
            </html>
        ";
    }
    
    private function getActivationEmailTemplate($name, $activation_link) {
        return "
            <html>
            <body style='font-family: Arial, sans-serif; background-color: #f5f5f5; padding: 20px;'>
                <table style='max-width: 600px; margin: 0 auto; background-color: white; padding: 40px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);'>
                    <tr>
                        <td>
                            <h2 style='color: #667eea; margin-bottom: 20px;'>Welcome to Zestta, {$name}!</h2>
                            <p style='color: #666; margin-bottom: 20px;'>
                                Your account has been created. Click the button below to set your password and activate your account.
                            </p>
                            <a href='{$activation_link}' style='background-color: #667eea; color: white; padding: 12px 30px; text-decoration: none; border-radius: 4px; display: inline-block; margin: 20px 0;'>
                                Activate Account
                            </a>
                            <p style='color: #999; font-size: 13px;'>Or copy this link: {$activation_link}</p>
                        </td>
                    </tr>
                </table>
            </body>
            </html>
        ";
    }
    
    private function getWalletTransferTemplate($data) {
        return "
            <html>
            <body style='font-family: Arial, sans-serif; background-color: #f5f5f5; padding: 20px;'>
                <table style='max-width: 600px; margin: 0 auto; background-color: white; padding: 40px; border-radius: 8px;'>
                    <tr>
                        <td>
                            <h2 style='color: #667eea;'>Wallet Transfer Notification</h2>
                            <p>You have received a wallet transfer:</p>
                            <table style='width: 100%; border-collapse: collapse; margin: 20px 0;'>
                                <tr style='background-color: #f9f9f9;'>
                                    <td style='padding: 10px; border: 1px solid #eee;'><strong>Amount:</strong></td>
                                    <td style='padding: 10px; border: 1px solid #eee;'>" . (isset($data['amount']) ? number_format($data['amount'], 2) : '') . "</td>
                                </tr>
                                <tr>
                                    <td style='padding: 10px; border: 1px solid #eee;'><strong>From:</strong></td>
                                    <td style='padding: 10px; border: 1px solid #eee;'>" . (isset($data['from_name']) ? $data['from_name'] : '') . "</td>
                                </tr>
                                <tr style='background-color: #f9f9f9;'>
                                    <td style='padding: 10px; border: 1px solid #eee;'><strong>Date:</strong></td>
                                    <td style='padding: 10px; border: 1px solid #eee;'>" . date('Y-m-d H:i:s') . "</td>
                                </tr>
                            </table>
                            <p style='color: #999; font-size: 12px;'>This is an automated notification. Please do not reply to this email.</p>
                        </td>
                    </tr>
                </table>
            </body>
            </html>
        ";
    }
    
    private function getWalletSpendTemplate($data) {
        return "
            <html>
            <body style='font-family: Arial, sans-serif; background-color: #f5f5f5; padding: 20px;'>
                <table style='max-width: 600px; margin: 0 auto; background-color: white; padding: 40px; border-radius: 8px;'>
                    <tr>
                        <td>
                            <h2 style='color: #667eea;'>Wallet Spend Notification</h2>
                            <p>Your wallet has been debited:</p>
                            <table style='width: 100%; border-collapse: collapse; margin: 20px 0;'>
                                <tr style='background-color: #f9f9f9;'>
                                    <td style='padding: 10px; border: 1px solid #eee;'><strong>Amount:</strong></td>
                                    <td style='padding: 10px; border: 1px solid #eee;'>" . (isset($data['amount']) ? number_format($data['amount'], 2) : '') . "</td>
                                </tr>
                                <tr>
                                    <td style='padding: 10px; border: 1px solid #eee;'><strong>Service:</strong></td>
                                    <td style='padding: 10px; border: 1px solid #eee;'>" . (isset($data['service']) ? $data['service'] : '') . "</td>
                                </tr>
                                <tr style='background-color: #f9f9f9;'>
                                    <td style='padding: 10px; border: 1px solid #eee;'><strong>Remaining Balance:</strong></td>
                                    <td style='padding: 10px; border: 1px solid #eee;'>" . (isset($data['remaining']) ? number_format($data['remaining'], 2) : '') . "</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </body>
            </html>
        ";
    }
    
    private function getApprovalEmailTemplate($data) {
        return "
            <html>
            <body style='font-family: Arial, sans-serif; background-color: #f5f5f5; padding: 20px;'>
                <table style='max-width: 600px; margin: 0 auto; background-color: white; padding: 40px; border-radius: 8px;'>
                    <tr>
                        <td>
                            <h2 style='color: #667eea;'>Approval Request</h2>
                            <p>An approval request is pending your action:</p>
                            <p><strong>Request Type:</strong> " . (isset($data['request_type']) ? ucfirst(str_replace('_', ' ', $data['request_type'])) : '') . "</p>
                            <p><strong>Requested By:</strong> " . (isset($data['requester_name']) ? $data['requester_name'] : '') . "</p>
                            <a href='" . base_url('approvals') . "' style='background-color: #667eea; color: white; padding: 12px 30px; text-decoration: none; border-radius: 4px; display: inline-block; margin: 20px 0;'>
                                Review Request
                            </a>
                        </td>
                    </tr>
                </table>
            </body>
            </html>
        ";
    }
}
?>