<?php

namespace App\Constants;
class RoleConstant
{

    const SUPER_ADMIN = 'superAdmin';
    const ADMIN = 'admin';
    const CLIENT = 'client';
    const FRONTEND = 'frontend';

    const accounting = 'accounting';
    const execution = 'execution';
    const execution188 = 'execution188';
    const executionAgent = 'executionAgent';

    const ENGLISH_TEACHER = 'englishTeacher';
    const AUDIT_AGENT = 'auditAgent';
    const LAWYER_AGENT = 'lawyerAgent';
    const ACCOUNTANT_AGENT = 'accountantAgent';
    const ACCOUNTANT_AGENT_888 = 'accountantAgent888';
    const EXECUTION_AGENT_888 = 'executionAgent888';
    const EXECUTION_AGENT_188 = 'executionAgent188';
    const EXECUTION_AGENT_888_Limit = 'executionAgent888Limit';
    const EXECUTION_AGENT_Skill = 'executionAgentSkill';
    const EXECUTION_AGENT_Student = 'executionAgentStudent';
    const EXECUTION_AGENT_Skill_Student = 'executionAgentSkill&Student';
    const EXECUTION_AGENT_Skill_Operator = 'executionAgentSkill&Operator';
    const EXECUTION_AGENT_Student_Operator = 'executionAgentStudent&Operator';
    const ticketAll = 'ticketAll';
    const ticketExecutiveAll = 'ticketExecutiveAll';
    const ticketFinancialAll = 'ticketFinancialAll';
    const ticketSkillAll = 'ticketSkillAll';
    const ticketSkillByOperator = 'ticketSkillByOperator';
    const ticketStudentAll = 'ticketStudentAll';
    const ticketStudentByOperator = 'ticketStudentByOperator';
    const ticketSponsershipAll = 'ticketSponsershipAll';
    const ticketSponsershipByOperator = 'ticketSponsershipByOperator';

    const Operator = 'operator';
    const Operator_Skill = 'operatorSkill';
    const Operator_Student = 'operatorStudent';
    const Operator_skill_and_student = 'operatorSkill&Student';
    const operatorSponsership = 'operatorSponsership';
    const executionSponsership = 'executionSponsership';
    const executionAgentSkillSponsership = 'executionAgentSkillSponsership';
    const sale = 'sale';

    const picktalk = 'picktalk';

    const ROLES = [
        self::SUPER_ADMIN,
        self::ADMIN,
        self::CLIENT,
        self::FRONTEND,
        self::AUDIT_AGENT,
        self::LAWYER_AGENT,
        self::ACCOUNTANT_AGENT,
        self::ACCOUNTANT_AGENT_888,
        self::EXECUTION_AGENT_888,
        self::EXECUTION_AGENT_188,
        self::EXECUTION_AGENT_888_Limit,
        self::ENGLISH_TEACHER,
        self::EXECUTION_AGENT_Skill,
        self::EXECUTION_AGENT_Student,
        self::EXECUTION_AGENT_Student_Operator,
        self::EXECUTION_AGENT_Skill_Operator,
        self::EXECUTION_AGENT_Skill_Student,
        self::sale,
        self::executionAgent,
        self::Operator_Skill,
        self::Operator_Student,
        self::Operator_skill_and_student,
        self::ticketAll,
        self::ticketExecutiveAll,
        self::ticketFinancialAll,
        self::ticketSkillAll,
        self::ticketSkillByOperator,
        self::ticketStudentAll,
        self::ticketStudentByOperator,
        self::operatorSponsership,
        self::executionSponsership,
        self::executionAgentSkillSponsership,
        self::ticketSponsershipAll,
        self::ticketSponsershipByOperator,
        self::sale,
        self::picktalk,
    ];

    const OPERATORS_ROLES = [
        self::SUPER_ADMIN,
        self::ADMIN,
        self::AUDIT_AGENT,
        self::LAWYER_AGENT,
        self::ACCOUNTANT_AGENT,
        self::ACCOUNTANT_AGENT_888,
        self::EXECUTION_AGENT_888,
        self::EXECUTION_AGENT_188,
        self::EXECUTION_AGENT_888_Limit,
        self::EXECUTION_AGENT_Skill,
        self::executionAgent,
        self::EXECUTION_AGENT_Skill_Student,
        self::Operator_Skill,
        self::Operator_Student,
        self::Operator_skill_and_student,
        self::EXECUTION_AGENT_Student,
        self::EXECUTION_AGENT_Student_Operator,
        self::EXECUTION_AGENT_Skill_Operator,
        self::operatorSponsership,
        self::executionSponsership,
        self::executionAgentSkillSponsership,
        self::sale,
        self::picktalk,
        //        self::ticketAll,
        //        self::ticketExecutiveAll,
        //        self::ticketFinancialAll,
        //        self::ticketSkillAll,
        //        self::ticketSkillByOperator,
        //        self::ticketStudentAll,
        //        self::ticketStudentByOperator,
    ];


    const CLIENTS_ROLES = [
        self::CLIENT,
    ];


    const ROLE_FILTER_BY_VISA_ID = [
        self::EXECUTION_AGENT_888 => [1, 7],
        self::EXECUTION_AGENT_888_Limit => [1],
        self::EXECUTION_AGENT_188 => [3],
        'executionAgent188&888' => [3, 1, 7],
        self::EXECUTION_AGENT_Skill => [6,9,11,17],
        self::Operator_Skill =>  [6, 9, 11, 17, 22],
        self::EXECUTION_AGENT_Skill_Operator =>  [6, 9, 11, 17],
        self::EXECUTION_AGENT_Student =>  [8, 12, 10],
        self::EXECUTION_AGENT_Student_Operator =>  [8, 12, 10],
        self::Operator_Student => [8,12,10],
        self::EXECUTION_AGENT_Skill_Student => [6, 9, 11, 8, 12, 10, 17],
        self::operatorSponsership =>[16, 18, 19],
        self::executionSponsership =>[16, 18, 19],
        self::executionAgentSkillSponsership => [6, 9, 11, 16, 18, 19],
    ];
}
